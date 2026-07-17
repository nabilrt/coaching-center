<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Setting;
use App\Services\SmsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $payments = Payment::with('student', 'receiver')
            ->when($request->search, fn ($q, $s) => $q->whereHas('student',
                fn ($q) => $q->where('name', 'like', "%$s%")->orWhere('student_id', 'like', "%$s%"))
                ->orWhere('receipt_no', 'like', "%$s%"))
            ->when($request->from, fn ($q, $d) => $q->whereDate('paid_on', '>=', $d))
            ->when($request->to, fn ($q, $d) => $q->whereDate('paid_on', '<=', $d))
            ->latest()
            ->paginate(20)->withQueryString();

        return view('payments.index', compact('payments'));
    }

    /** Show the fee-collection form for a specific invoice. */
    public function create(Invoice $invoice): View
    {
        $invoice->load('student.academicClass');

        return view('payments.create', compact('invoice'));
    }

    public function store(Request $request, Invoice $invoice, SmsService $sms): RedirectResponse
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:1', 'max:'.max(1, $invoice->balance())],
            'method' => ['required', 'in:cash,bkash,nagad,rocket,card,bank'],
            'txn_ref' => ['nullable', 'string', 'max:100'],
            'paid_on' => ['required', 'date'],
            'note' => ['nullable', 'string'],
            'send_sms' => ['nullable', 'boolean'],
        ]);

        $payment = Payment::create([
            'receipt_no' => 'RCP-'.now()->format('Ymd').'-'.str_pad((string) (Payment::count() + 1), 4, '0', STR_PAD_LEFT),
            'invoice_id' => $invoice->id,
            'student_id' => $invoice->student_id,
            'amount' => $data['amount'],
            'method' => $data['method'],
            'txn_ref' => $data['txn_ref'] ?? null,
            'paid_on' => $data['paid_on'],
            'received_by' => $request->user()->id,
            'note' => $data['note'] ?? null,
        ]);

        $invoice->recalculate();

        // Payment confirmation SMS.
        if ($request->boolean('send_sms') && Setting::get('sms_enabled_payment') === '1') {
            $student = $invoice->student;
            $message = SmsService::render(Setting::get('sms_template_payment', ''), [
                'student' => $student->bnName(),
                'amount' => number_format($payment->amount, 0),
                'due' => number_format($invoice->balance(), 0),
                'receipt' => $payment->receipt_no,
                'currency' => Setting::get('currency_symbol', '৳'),
                'institute' => Setting::get('institute_name_bn') ?: Setting::get('institute_name'),
            ]);
            $result = $sms->send($student->guardian_phone, $message, 'payment', $student->id);
            $payment->update(['sms_sent' => $result['success']]);
        }

        return redirect()->route('payments.receipt', $payment)
            ->with('success', __('Payment received. Receipt: ').$payment->receipt_no);
    }

    public function receipt(Payment $payment): View
    {
        $payment->load('invoice', 'student.academicClass', 'receiver');

        return view('payments.receipt', compact('payment'));
    }
}
