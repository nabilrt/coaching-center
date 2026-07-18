<?php

namespace App\Services;

use App\Models\Exam;
use App\Models\Grade;
use App\Models\Mark;
use App\Models\Student;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;

/**
 * Single source of truth for exam results: per-subject rows, totals, GPA,
 * grade, pass/fail and merit position.
 *
 * Grades and marks are loaded once per instance, so ranking a whole class
 * costs a handful of queries instead of a few per student.
 */
class ResultService
{
    private ?EloquentCollection $grades = null;

    /** @var array<int, Collection> Cached ranking per exam id. */
    private array $rankCache = [];

    /**
     * Every student of the exam's class/batch who has marks, ranked by total.
     * Ties share a position and the next position skips accordingly.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function ranked(Exam $exam): Collection
    {
        if (isset($this->rankCache[$exam->id])) {
            return $this->rankCache[$exam->id];
        }

        $exam->loadMissing('examSubjects.subject');

        $students = Student::where('academic_class_id', $exam->academic_class_id)
            ->when($exam->batch_id, fn ($q) => $q->where('batch_id', $exam->batch_id))
            ->orderBy('roll')->get();

        $marksByStudent = $exam->marks()->get()->groupBy('student_id');

        $results = $students
            ->map(fn (Student $s) => $this->build($exam, $s, $marksByStudent->get($s->id) ?? collect()))
            ->filter(fn (array $r) => $r['has_marks'])
            ->sortByDesc('obtained')
            ->values();

        $position = 0;
        $index = 0;
        $previous = null;

        $results = $results->map(function (array $r) use (&$position, &$index, &$previous) {
            $index++;
            $total = round($r['obtained'], 2);

            if ($previous === null || $total < $previous) {
                $position = $index;
                $previous = $total;
            }

            $r['position'] = $position;

            return $r;
        });

        return $this->rankCache[$exam->id] = $results;
    }

    /**
     * One student's result for an exam, including merit position.
     *
     * @return array<string, mixed>
     */
    public function forStudent(Exam $exam, Student $student): array
    {
        $ranked = $this->ranked($exam);
        $found = $ranked->first(fn (array $r) => $r['student']->id === $student->id);

        if ($found) {
            return $found;
        }

        // Student sat no papers (or isn't in the exam's batch) — still render
        // a card, just without a position.
        $exam->loadMissing('examSubjects.subject');
        $marks = $exam->marks()->where('student_id', $student->id)->get();

        return $this->build($exam, $student, $marks);
    }

    /** Total marks available in the exam. */
    public function fullTotal(Exam $exam): float
    {
        $exam->loadMissing('examSubjects');

        return (float) $exam->examSubjects->sum('full_marks');
    }

    /**
     * @param  Collection<int, Mark>  $marks
     * @return array<string, mixed>
     */
    private function build(Exam $exam, Student $student, Collection $marks): array
    {
        $obtained = 0.0;
        $fullTotal = 0.0;
        $gpaSum = 0.0;
        $failed = false;
        $rows = [];

        foreach ($exam->examSubjects as $es) {
            $mark = $marks->firstWhere('exam_subject_id', $es->id);
            $score = $mark ? (float) $mark->obtained_marks : 0.0;
            $absent = (bool) ($mark?->is_absent ?? false);
            $percentage = $es->full_marks > 0 ? $score / $es->full_marks * 100 : 0;
            $grade = $this->gradeFor($percentage);
            $isFail = $absent || $score < (float) $es->pass_marks;

            if ($isFail) {
                $failed = true;
            }

            $obtained += $score;
            $fullTotal += (float) $es->full_marks;
            $gpaSum += (float) ($grade?->gpa_point ?? 0);

            $rows[] = [
                'subject' => $es->subject?->localizedName() ?? '-',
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

        return [
            'student' => $student,
            'rows' => $rows,
            'obtained' => $obtained,
            'full_total' => $fullTotal,
            'percentage' => $avgPercent,
            'gpa' => $subjectCount > 0 ? round($failed ? 0 : $gpaSum / $subjectCount, 2) : 0,
            'grade' => $failed ? 'F' : ($this->gradeFor($avgPercent)?->name ?? '-'),
            'passed' => ! $failed,
            'has_marks' => $marks->isNotEmpty(),
            'position' => null,
        ];
    }

    private function gradeFor(float $percentage): ?Grade
    {
        $this->grades ??= Grade::orderByDesc('min_percentage')->get();

        return $this->grades->first(
            fn (Grade $g) => $percentage >= (float) $g->min_percentage && $percentage <= (float) $g->max_percentage
        );
    }
}
