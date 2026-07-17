<?php

namespace App\Http\Controllers;

use App\Models\AcademicClass;
use App\Models\Attendance;
use App\Models\Batch;
use App\Models\Setting;
use App\Models\Student;
use App\Services\SmsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $classes = AcademicClass::orderBy('numeric_order')->get();
        $batches = Batch::orderBy('name')->get();
        $date = $request->input('date', now()->toDateString());

        $students = collect();
        $existing = collect();
        if ($request->filled('class_id')) {
            $students = Student::where('academic_class_id', $request->class_id)
                ->when($request->batch_id, fn ($q, $id) => $q->where('batch_id', $id))
                ->where('status', 'active')
                ->orderByRaw('CAST(roll AS UNSIGNED)')->orderBy('name')
                ->get();

            $existing = Attendance::whereIn('student_id', $students->pluck('id'))
                ->whereDate('date', $date)->get()->keyBy('student_id');
        }

        return view('attendance.index', compact('classes', 'batches', 'students', 'existing', 'date'));
    }

    /** Save attendance and auto-SMS guardians of absentees (unique feature). */
    public function store(Request $request, SmsService $sms): RedirectResponse
    {
        $data = $request->validate([
            'date' => ['required', 'date'],
            'batch_id' => ['nullable', 'exists:batches,id'],
            'status' => ['required', 'array'],
            'status.*' => ['required', 'in:present,absent,late,leave'],
        ]);

        $absentStudentIds = [];

        DB::transaction(function () use ($data, $request, &$absentStudentIds) {
            foreach ($data['status'] as $studentId => $status) {
                $attendance = Attendance::updateOrCreate(
                    ['student_id' => $studentId, 'date' => $data['date']],
                    [
                        'batch_id' => $data['batch_id'] ?? null,
                        'status' => $status,
                        'marked_by' => $request->user()->id,
                    ]
                );

                if (in_array($status, ['absent', 'late']) && ! $attendance->sms_sent) {
                    $absentStudentIds[] = $studentId;
                }
            }
        });

        // Auto-notify guardians of absent/late students.
        $sentCount = 0;
        if ($request->boolean('notify_absent') && Setting::get('sms_enabled_attendance') === '1') {
            $students = Student::whereIn('id', $absentStudentIds)->get();
            $template = Setting::get('sms_template_attendance', '');
            $statuses = $data['status'];
            $statusBn = ['present' => 'উপস্থিত', 'absent' => 'অনুপস্থিত', 'late' => 'বিলম্বিত', 'leave' => 'ছুটিতে'];
            $institute = Setting::get('institute_name_bn') ?: Setting::get('institute_name');

            foreach ($students as $student) {
                $message = SmsService::render($template, [
                    'student' => $student->bnName(),
                    'status' => $statusBn[$statuses[$student->id]] ?? $statuses[$student->id],
                    'date' => date('d M Y', strtotime($data['date'])),
                    'institute' => $institute,
                ]);
                $result = $sms->send($student->guardian_phone, $message, 'attendance', $student->id);
                if ($result['success']) {
                    Attendance::where('student_id', $student->id)
                        ->whereDate('date', $data['date'])->update(['sms_sent' => true]);
                    $sentCount++;
                }
            }
        }

        $msg = __('Attendance saved.');
        if ($sentCount > 0) {
            $msg .= ' '.__(':count guardians notified.', ['count' => $sentCount]);
        }

        return back()->with('success', $msg);
    }
}
