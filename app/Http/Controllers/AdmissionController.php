<?php

namespace App\Http\Controllers;

use App\Models\AcademicClass;
use App\Models\Batch;
use App\Models\Invoice;
use App\Models\Setting;
use App\Models\Student;
use App\Services\SmsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdmissionController extends Controller
{
    public function create(): View
    {
        return view('admissions.create', [
            'student' => new Student(['admission_date' => now()->toDateString()]),
            'classes' => AcademicClass::orderBy('numeric_order')->get(),
            'batches' => Batch::orderBy('name')->get(),
            'nextId' => Student::generateStudentId(),
        ]);
    }

    public function store(Request $request, SmsService $sms): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'name_bn' => ['nullable', 'string', 'max:255'],
            'roll' => ['nullable', 'string', 'max:50'],
            'academic_class_id' => ['required', 'exists:academic_classes,id'],
            'batch_id' => ['nullable', 'exists:batches,id'],
            'gender' => ['nullable', 'in:male,female,other'],
            'dob' => ['nullable', 'date'],
            'blood_group' => ['nullable', 'string', 'max:10'],
            'phone' => ['nullable', 'string', 'max:20'],
            'guardian_name' => ['required', 'string', 'max:255'],
            'guardian_name_bn' => ['nullable', 'string', 'max:255'],
            'guardian_relation' => ['nullable', 'string', 'max:50'],
            'guardian_phone' => ['required', 'string', 'max:20'],
            'guardian_phone_alt' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'admission_date' => ['nullable', 'date'],
            'monthly_fee' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'max:2048'],
            'auto_roll' => ['nullable', 'boolean'],
            'create_admission_invoice' => ['nullable', 'boolean'],
        ]);

        $class = AcademicClass::findOrFail($data['academic_class_id']);

        $student = DB::transaction(function () use ($request, $data, $class) {
            // Auto roll: next number within the class.
            if ($request->boolean('auto_roll') || empty($data['roll'])) {
                $maxRoll = (int) Student::where('academic_class_id', $class->id)->max(DB::raw('CAST(roll AS UNSIGNED)'));
                $data['roll'] = (string) ($maxRoll + 1);
            }

            $data['student_id'] = Student::generateStudentId();
            $data['status'] = 'active';

            if ($request->hasFile('photo')) {
                $data['photo'] = $request->file('photo')->store('students', 'public');
            }

            $student = Student::create($data);

            // Optional admission-fee invoice.
            if ($request->boolean('create_admission_invoice') && $class->admission_fee > 0) {
                $invoice = new Invoice([
                    'invoice_no' => 'INV-'.now()->format('Ymd').'-'.str_pad((string) (Invoice::count() + 1), 4, '0', STR_PAD_LEFT),
                    'student_id' => $student->id,
                    'title' => __('Admission Fee'),
                    'period_year' => now()->year,
                    'amount' => $class->admission_fee,
                    'due_date' => now()->addDays(7)->toDateString(),
                    'created_by' => $request->user()->id,
                ]);
                $invoice->save();
                $invoice->recalculate();
            }

            return $student;
        });

        // Welcome/admission SMS to guardian.
        if (Setting::get('sms_enabled_admission') === '1') {
            $message = SmsService::render(Setting::get('sms_template_admission', ''), [
                'student' => $student->bnName(),
                'student_id' => $student->student_id,
                'roll' => $student->roll,
                'class' => $class->bnName(),
                'institute' => Setting::get('institute_name_bn') ?: Setting::get('institute_name'),
            ]);
            $sms->send($student->guardian_phone, $message, 'admission', $student->id);
        }

        return redirect()->route('students.show', $student)
            ->with('success', __('Student admitted successfully. ID: ').$student->student_id);
    }
}
