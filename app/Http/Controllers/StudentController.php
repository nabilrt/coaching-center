<?php

namespace App\Http\Controllers;

use App\Models\AcademicClass;
use App\Models\Batch;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $students = Student::with(['academicClass', 'batch'])
            ->when($request->search, function ($q, $s) {
                $q->where(fn ($q) => $q->where('name', 'like', "%$s%")
                    ->orWhere('student_id', 'like', "%$s%")
                    ->orWhere('roll', 'like', "%$s%")
                    ->orWhere('guardian_phone', 'like', "%$s%")
                    ->orWhere('phone', 'like', "%$s%"));
            })
            ->when($request->class_id, fn ($q, $id) => $q->where('academic_class_id', $id))
            ->when($request->batch_id, fn ($q, $id) => $q->where('batch_id', $id))
            ->when($request->status, fn ($q, $st) => $q->where('status', $st))
            ->latest()
            ->paginate(20)->withQueryString();

        $classes = AcademicClass::orderBy('numeric_order')->get();
        $batches = Batch::orderBy('name')->get();

        return view('students.index', compact('students', 'classes', 'batches'));
    }

    public function show(Student $student): View
    {
        $student->load(['academicClass', 'batch', 'invoices', 'payments', 'marks.exam', 'marks.examSubject.subject']);

        // Simple performance series across published exams.
        $performance = $student->marks()
            ->whereHas('exam', fn ($q) => $q->where('is_published', true))
            ->with(['exam', 'examSubject'])
            ->get()
            ->groupBy('exam_id')
            ->map(function ($group) {
                $obtained = $group->sum('obtained_marks');
                $full = $group->sum(fn ($m) => $m->examSubject->full_marks);
                $exam = $group->first()->exam;

                return [
                    'label' => $exam->localizedName(),
                    'percentage' => $full > 0 ? round($obtained / $full * 100, 2) : 0,
                ];
            })->values();

        return view('students.show', compact('student', 'performance'));
    }

    public function edit(Student $student): View
    {
        return view('students.edit', [
            'student' => $student,
            'classes' => AcademicClass::orderBy('numeric_order')->get(),
            'batches' => Batch::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Student $student): RedirectResponse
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
            'status' => ['required', 'in:active,inactive'],
            'notes' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('photo')) {
            if ($student->photo) {
                Storage::disk('public')->delete($student->photo);
            }
            $data['photo'] = $request->file('photo')->store('students', 'public');
        }

        $student->update($data);

        return redirect()->route('students.show', $student)->with('success', __('Student').' '.__('updated.'));
    }

    public function destroy(Student $student): RedirectResponse
    {
        if ($student->photo) {
            Storage::disk('public')->delete($student->photo);
        }
        $student->delete();

        return redirect()->route('students.index')->with('success', __('Student').' '.__('deleted.'));
    }

    /** Printable ID card with QR code (unique feature). */
    public function idCard(Student $student): View
    {
        $student->load('academicClass', 'batch');

        return view('students.id_card', compact('student'));
    }
}
