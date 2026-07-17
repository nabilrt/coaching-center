<?php

namespace App\Http\Controllers;

use App\Models\AcademicClass;
use App\Models\Invoice;
use App\Models\Setting;
use App\Models\Student;
use App\Services\SmsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class FeeController extends Controller
{
    public function index(Request $request): View
    {
        $invoices = Invoice::with('student.academicClass')
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->month, fn ($q, $m) => $q->where('period_month', $m))
            ->when($request->year, fn ($q, $y) => $q->where('period_year', $y))
            ->when($request->search, fn ($q, $s) => $q->whereHas('student',
                fn ($q) => $q->where('name', 'like', "%$s%")->orWhere('student_id', 'like', "%$s%")))
            ->latest()
            ->paginate(20)->withQueryString();

        $summary = [
            'total' => (float) Invoice::sum('net_amount'),
            'collected' => (float) Invoice::sum('paid_amount'),
            'due' => (float) Invoice::whereIn('status', ['unpaid', 'partial'])
                ->selectRaw('COALESCE(SUM(net_amount - paid_amount),0) as d')->value('d'),
        ];

        return view('fees.index', compact('invoices', 'summary'));
    }

    public function create(): View
    {
        return view('fees.create', [
            'students' => Student::where('status', 'active')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'title' => ['required', 'string', 'max:255'],
            'period_month' => ['nullable', 'integer', 'between:1,12'],
            'period_year' => ['nullable', 'integer'],
            'amount' => ['required', 'numeric', 'min:0'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'fine' => ['nullable', 'numeric', 'min:0'],
            'due_date' => ['nullable', 'date'],
            'note' => ['nullable', 'string'],
        ]);

        $data['invoice_no'] = $this->nextInvoiceNo();
        $data['created_by'] = $request->user()->id;

        $invoice = Invoice::create($data);
        $invoice->recalculate();

        return redirect()->route('fees.index')->with('success', __('Invoice').' '.__('saved.'));
    }

    /** Bulk-generate monthly fee invoices for a class or all students. */
    public function generateForm(): View
    {
        return view('fees.generate', [
            'classes' => AcademicClass::orderBy('numeric_order')->get(),
        ]);
    }

    public function generate(Request $request): RedirectResponse
    {
        $request->validate([
            'academic_class_id' => ['nullable', 'exists:academic_classes,id'],
            'period_month' => ['required', 'integer', 'between:1,12'],
            'period_year' => ['required', 'integer'],
            'due_date' => ['nullable', 'date'],
        ]);

        $month = (int) $request->period_month;
        $year = (int) $request->period_year;
        $monthName = date('F', mktime(0, 0, 0, $month, 1));

        $students = Student::where('status', 'active')
            ->when($request->academic_class_id, fn ($q, $id) => $q->where('academic_class_id', $id))
            ->with('academicClass')
            ->get();

        $created = 0;
        DB::transaction(function () use ($students, $month, $year, $monthName, $request, &$created) {
            foreach ($students as $student) {
                // Skip if a monthly invoice already exists for this period.
                $exists = Invoice::where('student_id', $student->id)
                    ->where('period_month', $month)
                    ->where('period_year', $year)
                    ->where('title', 'like', 'Monthly Fee%')
                    ->exists();
                if ($exists) {
                    continue;
                }

                $fee = $student->effectiveMonthlyFee();
                if ($fee <= 0) {
                    continue;
                }

                $invoice = Invoice::create([
                    'invoice_no' => $this->nextInvoiceNo(),
                    'student_id' => $student->id,
                    'title' => "Monthly Fee - $monthName $year",
                    'period_month' => $month,
                    'period_year' => $year,
                    'amount' => $fee,
                    'due_date' => $request->due_date ?: now()->setDate($year, $month, 10)->toDateString(),
                    'created_by' => $request->user()->id,
                ]);
                $invoice->recalculate();
                $created++;
            }
        });

        return redirect()->route('fees.index')
            ->with('success', __(':count invoices generated.', ['count' => $created]));
    }

    public function show(Invoice $invoice): View
    {
        $invoice->load('student.academicClass', 'payments.receiver');

        return view('fees.show', compact('invoice'));
    }

    public function destroy(Invoice $invoice): RedirectResponse
    {
        $invoice->delete();

        return back()->with('success', __('Invoice').' '.__('deleted.'));
    }

    /** Send a fee reminder SMS to the guardian for one invoice. */
    public function remind(Invoice $invoice, SmsService $sms): RedirectResponse
    {
        $this->sendReminder($invoice, $sms);

        return back()->with('success', __('Fee reminder sent.'));
    }

    /** Send reminders in bulk to all students with outstanding dues. */
    public function remindAll(Request $request, SmsService $sms): RedirectResponse
    {
        $invoices = Invoice::with('student')
            ->whereIn('status', ['unpaid', 'partial'])
            ->when($request->academic_class_id, fn ($q, $id) =>
                $q->whereHas('student', fn ($q) => $q->where('academic_class_id', $id)))
            ->get();

        $sent = 0;
        foreach ($invoices as $invoice) {
            if ($this->sendReminder($invoice, $sms)) {
                $sent++;
            }
        }

        return back()->with('success', __(':count fee reminders sent.', ['count' => $sent]));
    }

    private function sendReminder(Invoice $invoice, SmsService $sms): bool
    {
        if (Setting::get('sms_enabled_fee') !== '1') {
            return false;
        }

        $student = $invoice->student;
        $message = SmsService::render(Setting::get('sms_template_fee', ''), [
            'student' => $student->bnName(),
            'due' => number_format($invoice->balance(), 0),
            'title' => $invoice->title,
            'due_date' => optional($invoice->due_date)->format('d M Y'),
            'currency' => Setting::get('currency_symbol', '৳'),
            'institute' => Setting::get('institute_name_bn') ?: Setting::get('institute_name'),
        ]);

        $result = $sms->send($student->guardian_phone, $message, 'fee', $student->id);

        if ($result['success']) {
            $invoice->update(['reminder_sent' => true]);
        }

        return $result['success'];
    }

    private function nextInvoiceNo(): string
    {
        return 'INV-'.now()->format('Ymd').'-'.str_pad((string) (Invoice::count() + 1), 4, '0', STR_PAD_LEFT);
    }
}
