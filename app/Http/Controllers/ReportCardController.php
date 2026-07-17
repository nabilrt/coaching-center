<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Grade;
use App\Models\Student;
use Illuminate\View\View;

class ReportCardController extends Controller
{
    /** List exams that can produce report cards (term / final). */
    public function index(): View
    {
        $exams = Exam::with('academicClass')
            ->whereIn('type', ['term', 'final'])
            ->withCount('marks')
            ->latest()->paginate(15);

        return view('reportcards.index', compact('exams'));
    }

    /** Merit list for an exam: every student ranked by total marks. */
    public function exam(Exam $exam): View
    {
        $exam->load('academicClass', 'examSubjects.subject');

        $students = Student::where('academic_class_id', $exam->academic_class_id)
            ->when($exam->batch_id, fn ($q) => $q->where('batch_id', $exam->batch_id))
            ->get();

        $results = $students->map(function ($student) use ($exam) {
            return $this->buildResult($exam, $student);
        })->filter(fn ($r) => $r['has_marks'])
            ->sortByDesc('obtained')->values();

        // Assign positions.
        $results = $results->map(function ($r, $i) {
            $r['position'] = $i + 1;

            return $r;
        });

        return view('reportcards.exam', compact('exam', 'results'));
    }

    /** Printable individual report card. */
    public function student(Exam $exam, Student $student): View
    {
        $exam->load('academicClass', 'examSubjects.subject');
        $result = $this->buildResult($exam, $student, withRank: true);

        return view('reportcards.student', compact('exam', 'student', 'result'));
    }

    /**
     * Compute a student's consolidated result for an exam.
     *
     * @return array<string, mixed>
     */
    private function buildResult(Exam $exam, Student $student, bool $withRank = false): array
    {
        $marks = $exam->marks()
            ->where('student_id', $student->id)
            ->with('examSubject.subject')
            ->get();

        $obtained = 0;
        $fullTotal = 0;
        $gpaSum = 0;
        $failed = false;
        $rows = [];

        foreach ($exam->examSubjects as $es) {
            $mark = $marks->firstWhere('exam_subject_id', $es->id);
            $score = $mark ? (float) $mark->obtained_marks : 0;
            $absent = $mark?->is_absent ?? false;
            $percentage = $es->full_marks > 0 ? $score / $es->full_marks * 100 : 0;
            $grade = Grade::forPercentage($percentage);
            $isFail = $absent || $score < $es->pass_marks;
            if ($isFail) {
                $failed = true;
            }

            $obtained += $score;
            $fullTotal += (float) $es->full_marks;
            $gpaSum += $grade?->gpa_point ?? 0;

            $rows[] = [
                'subject' => $es->subject->localizedName(),
                'full' => (float) $es->full_marks,
                'pass' => (float) $es->pass_marks,
                'obtained' => $score,
                'absent' => $absent,
                'grade' => $absent ? '-' : ($grade?->name ?? '-'),
                'is_fail' => $isFail,
            ];
        }

        $subjectCount = $exam->examSubjects->count();
        $avgPercent = $fullTotal > 0 ? round($obtained / $fullTotal * 100, 2) : 0;
        $gpa = $subjectCount > 0 ? round($failed ? 0 : $gpaSum / $subjectCount, 2) : 0;
        $overallGrade = $failed ? 'F' : (Grade::forPercentage($avgPercent)?->name ?? '-');

        $result = [
            'student' => $student,
            'rows' => $rows,
            'obtained' => $obtained,
            'full_total' => $fullTotal,
            'percentage' => $avgPercent,
            'gpa' => $gpa,
            'grade' => $overallGrade,
            'passed' => ! $failed,
            'has_marks' => $marks->isNotEmpty(),
            'position' => null,
        ];

        if ($withRank) {
            $result['position'] = $this->positionOf($exam, $student);
        }

        return $result;
    }

    private function positionOf(Exam $exam, Student $student): ?int
    {
        $students = Student::where('academic_class_id', $exam->academic_class_id)
            ->when($exam->batch_id, fn ($q) => $q->where('batch_id', $exam->batch_id))
            ->get();

        $totals = $students->map(fn ($s) => [
            'id' => $s->id,
            'obtained' => (float) $exam->marks()->where('student_id', $s->id)->sum('obtained_marks'),
            'has' => $exam->marks()->where('student_id', $s->id)->exists(),
        ])->filter(fn ($r) => $r['has'])->sortByDesc('obtained')->values();

        foreach ($totals as $i => $row) {
            if ($row['id'] === $student->id) {
                return $i + 1;
            }
        }

        return null;
    }
}
