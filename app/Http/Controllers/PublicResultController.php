<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Grade;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Public, login-free portal so parents can check results and dues
 * using the student ID printed on the ID card.
 */
class PublicResultController extends Controller
{
    public function form(): View
    {
        return view('public.result');
    }

    public function lookup(Request $request): View
    {
        $data = $request->validate([
            'student_id' => ['required', 'string'],
        ]);

        $student = Student::with('academicClass', 'batch')
            ->where('student_id', $data['student_id'])
            ->first();

        $results = [];
        $totalDue = 0;

        if ($student) {
            $totalDue = $student->totalDue();

            $exams = Exam::where('academic_class_id', $student->academic_class_id)
                ->where('is_published', true)
                ->with('examSubjects.subject')
                ->latest()->get();

            foreach ($exams as $exam) {
                $marks = $exam->marks()->where('student_id', $student->id)
                    ->with('examSubject.subject')->get();
                if ($marks->isEmpty()) {
                    continue;
                }

                $obtained = $marks->sum('obtained_marks');
                $full = $marks->sum(fn ($m) => $m->examSubject->full_marks);
                $percentage = $full > 0 ? round($obtained / $full * 100, 2) : 0;

                $results[] = [
                    'exam' => $exam->localizedName(),
                    'date' => optional($exam->exam_date)->format('d M Y'),
                    'obtained' => $obtained,
                    'full' => $full,
                    'percentage' => $percentage,
                    'grade' => Grade::forPercentage($percentage)?->name ?? '-',
                    'subjects' => $marks->map(fn ($m) => [
                        'name' => $m->examSubject->subject->localizedName(),
                        'obtained' => (float) $m->obtained_marks,
                        'full' => (float) $m->examSubject->full_marks,
                        'absent' => $m->is_absent,
                    ]),
                ];
            }
        }

        return view('public.result', compact('student', 'results', 'totalDue'))
            ->with('searched', true);
    }
}
