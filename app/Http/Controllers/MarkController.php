<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Grade;
use App\Models\Mark;
use App\Models\Setting;
use App\Models\Student;
use App\Services\SmsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MarkController extends Controller
{
    /** Marks-entry grid: students (rows) × subjects (columns). */
    public function entry(Exam $exam): View
    {
        $exam->load('examSubjects.subject', 'academicClass');

        $students = Student::where('academic_class_id', $exam->academic_class_id)
            ->when($exam->batch_id, fn ($q) => $q->where('batch_id', $exam->batch_id))
            ->where('status', 'active')
            ->orderByRaw('CAST(roll AS UNSIGNED)')->orderBy('name')
            ->get();

        // Existing marks keyed by "studentId-examSubjectId".
        $existing = $exam->marks()->get()
            ->keyBy(fn ($m) => $m->student_id.'-'.$m->exam_subject_id);

        return view('marks.entry', compact('exam', 'students', 'existing'));
    }

    public function store(Request $request, Exam $exam): RedirectResponse
    {
        $data = $request->validate([
            'marks' => ['required', 'array'],
            // marks[studentId][examSubjectId] = ['obtained' => x, 'absent' => 0/1]
        ]);

        $examSubjects = $exam->examSubjects()->get()->keyBy('id');

        DB::transaction(function () use ($data, $exam, $examSubjects) {
            foreach ($data['marks'] as $studentId => $subjects) {
                foreach ($subjects as $examSubjectId => $entry) {
                    $es = $examSubjects->get($examSubjectId);
                    if (! $es) {
                        continue;
                    }

                    $absent = ! empty($entry['absent']);
                    $obtained = $absent ? 0 : (float) ($entry['obtained'] ?? 0);
                    $percentage = $es->full_marks > 0 ? $obtained / $es->full_marks * 100 : 0;
                    $grade = $absent ? null : Grade::forPercentage($percentage);

                    Mark::updateOrCreate(
                        ['exam_subject_id' => $examSubjectId, 'student_id' => $studentId],
                        [
                            'exam_id' => $exam->id,
                            'obtained_marks' => $obtained,
                            'is_absent' => $absent,
                            'grade' => $grade?->name,
                            'gpa_point' => $grade?->gpa_point,
                        ]
                    );
                }
            }
        });

        return back()->with('success', __('Marks saved successfully.'));
    }

    /**
     * Send quiz/exam marks to each student's guardian via SMS.
     * For single-subject quizzes this sends the subject score; for multi-subject
     * exams it sends the aggregate total.
     */
    public function sendSms(Exam $exam, SmsService $sms): RedirectResponse
    {
        if (Setting::get('sms_enabled_quiz') !== '1') {
            return back()->with('error', __('Quiz SMS is disabled in settings.'));
        }

        $exam->load('examSubjects.subject');
        $template = Setting::get('sms_template_quiz', '');
        $institute = Setting::get('institute_name_bn') ?: Setting::get('institute_name');

        $marks = $exam->marks()->with('student', 'examSubject.subject')->get()
            ->groupBy('student_id');

        $sent = 0;
        foreach ($marks as $studentMarks) {
            $student = $studentMarks->first()->student;
            if (! $student || ! $student->guardian_phone) {
                continue;
            }

            $obtained = $studentMarks->sum('obtained_marks');
            $total = $studentMarks->sum(fn ($m) => $m->examSubject->full_marks);

            // Single-subject quiz → include the subject name (always Bangla).
            $subjectName = $studentMarks->count() === 1
                ? $studentMarks->first()->examSubject->subject->bnName()
                : 'সকল বিষয়';

            $message = SmsService::render($template, [
                'student' => $student->bnName(),
                'marks' => rtrim(rtrim(number_format($obtained, 2, '.', ''), '0'), '.'),
                'total' => rtrim(rtrim(number_format($total, 2, '.', ''), '0'), '.'),
                'exam' => $exam->bnName(),
                'subject' => $subjectName,
                'institute' => $institute,
            ]);

            $result = $sms->send($student->guardian_phone, $message, 'quiz', $student->id);
            if ($result['success']) {
                $sent++;
            }
        }

        $exam->update(['marks_sms_sent' => true]);

        return back()->with('success', __(':count marks SMS sent to parents.', ['count' => $sent]));
    }
}
