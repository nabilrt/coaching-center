<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Grade;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

/**
 * Public, login-free portal so parents can check results and dues
 * using the student ID printed on the ID card.
 */
class PublicResultController extends Controller
{
    /** How many months of attendance history the trend covers. */
    private const ATTENDANCE_MONTHS = 6;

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
        $trend = [];
        $attendance = null;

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

            // Oldest → newest so the line reads left-to-right, capped at the
            // last 10 exams to stay legible on a phone.
            $trend = collect($results)->reverse()
                ->map(fn ($r) => ['label' => $r['exam'], 'percentage' => $r['percentage']])
                ->values()->take(-10)->values()->all();

            $attendance = $this->attendanceSummary($student);
        }

        return view('public.result', compact('student', 'results', 'totalDue', 'trend', 'attendance'))
            ->with('searched', true);
    }

    /**
     * Overall and month-by-month attendance for the recent window.
     * Returns null when nothing has been recorded yet.
     *
     * @return array<string, mixed>|null
     */
    private function attendanceSummary(Student $student): ?array
    {
        $since = now()->subMonths(self::ATTENDANCE_MONTHS - 1)->startOfMonth();

        $records = $student->attendances()
            ->where('date', '>=', $since)
            ->get(['date', 'status']);

        if ($records->isEmpty()) {
            return null;
        }

        // Arriving late still counts as showing up.
        $isPresent = fn ($r) => in_array($r->status, ['present', 'late'], true);

        $months = [];
        for ($i = self::ATTENDANCE_MONTHS - 1; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $inMonth = $records->filter(fn ($r) => Carbon::parse($r->date)->isSameMonth($month));

            $months[] = [
                'label' => $month->format('M'),
                'percentage' => $inMonth->isEmpty()
                    ? null
                    : round($inMonth->filter($isPresent)->count() / $inMonth->count() * 100),
            ];
        }

        $total = $records->count();
        $present = $records->filter($isPresent)->count();

        return [
            'total' => $total,
            'present' => $present,
            'absent' => $total - $present,
            'percentage' => round($present / $total * 100),
            'months' => $months,
        ];
    }
}
