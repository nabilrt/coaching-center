<?php

namespace App\Http\Controllers;

use App\Models\AcademicClass;
use App\Models\Batch;
use App\Models\Exam;
use App\Models\Subject;
use App\Services\ResultService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ExamController extends Controller
{
    public function index(Request $request): View
    {
        $exams = Exam::with('academicClass', 'batch')
            ->withCount('marks')
            ->when($request->type, fn ($q, $t) => $q->where('type', $t))
            ->when($request->class_id, fn ($q, $id) => $q->where('academic_class_id', $id))
            ->latest()
            ->paginate(15)->withQueryString();

        $classes = AcademicClass::orderBy('numeric_order')->get();

        return view('exams.index', compact('exams', 'classes'));
    }

    public function create(): View
    {
        return view('exams.create', [
            'exam' => new Exam(['exam_date' => now()->toDateString(), 'type' => 'quiz']),
            'classes' => AcademicClass::orderBy('numeric_order')->get(),
            'batches' => Batch::orderBy('name')->get(),
            'subjects' => Subject::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'name_bn' => ['nullable', 'string', 'max:255'],
            'type' => ['required', 'in:quiz,class_test,term,final'],
            'academic_class_id' => ['required', 'exists:academic_classes,id'],
            'batch_id' => ['nullable', 'exists:batches,id'],
            'exam_date' => ['nullable', 'date'],
            'description' => ['nullable', 'string'],
            'subjects' => ['required', 'array', 'min:1'],
            'subjects.*.subject_id' => ['required', 'exists:subjects,id'],
            'subjects.*.full_marks' => ['required', 'numeric', 'min:1'],
            'subjects.*.pass_marks' => ['required', 'numeric', 'min:0'],
        ]);

        $exam = DB::transaction(function () use ($data, $request) {
            $exam = Exam::create([
                'name' => $data['name'],
                'name_bn' => $data['name_bn'] ?? null,
                'type' => $data['type'],
                'academic_class_id' => $data['academic_class_id'],
                'batch_id' => $data['batch_id'] ?? null,
                'exam_date' => $data['exam_date'] ?? null,
                'description' => $data['description'] ?? null,
                'created_by' => $request->user()->id,
            ]);

            foreach ($data['subjects'] as $s) {
                $exam->examSubjects()->create([
                    'subject_id' => $s['subject_id'],
                    'full_marks' => $s['full_marks'],
                    'pass_marks' => $s['pass_marks'],
                ]);
            }

            return $exam;
        });

        return redirect()->route('marks.entry', $exam)
            ->with('success', __('Exam created. Now enter marks.'));
    }

    public function show(Exam $exam, ResultService $results): View
    {
        $exam->load('academicClass', 'batch', 'examSubjects.subject');

        $ranked = $results->ranked($exam);

        // Top 4 and bottom 4 (lowest scorers, worst first).
        $topStudents = $ranked->take(4);
        $bottomStudents = $ranked->count() > 4
            ? $ranked->slice(-4)->reverse()->values()
            : collect();

        return view('exams.show', compact('exam', 'topStudents', 'bottomStudents'));
    }

    /** Printable, fully-ranked merit list for the notice board. */
    public function merit(Exam $exam, ResultService $results): View
    {
        $exam->load('academicClass', 'batch', 'examSubjects.subject');

        return view('exams.merit', [
            'exam' => $exam,
            'results' => $results->ranked($exam),
        ]);
    }

    public function destroy(Exam $exam): RedirectResponse
    {
        $exam->delete();

        return redirect()->route('exams.index')->with('success', __('Exam').' '.__('deleted.'));
    }

    public function togglePublish(Exam $exam): RedirectResponse
    {
        $exam->update(['is_published' => ! $exam->is_published]);

        return back()->with('success', $exam->is_published ? __('Published') : __('Unpublished'));
    }
}
