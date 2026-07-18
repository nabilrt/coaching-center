<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Student;
use App\Services\ResultService;
use Illuminate\View\View;

class ReportCardController extends Controller
{
    public function __construct(private readonly ResultService $results) {}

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
        $results = $this->results->ranked($exam);

        return view('reportcards.exam', compact('exam', 'results'));
    }

    /** Printable individual report card. */
    public function student(Exam $exam, Student $student): View
    {
        $exam->load('academicClass', 'examSubjects.subject');
        $result = $this->results->forStudent($exam, $student);

        return view('reportcards.student', compact('exam', 'student', 'result'));
    }
}
