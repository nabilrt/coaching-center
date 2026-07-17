<?php

namespace App\Http\Controllers;

use App\Models\AcademicClass;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SubjectController extends Controller
{
    public function index(Request $request): View
    {
        $subjects = Subject::with(['academicClass', 'teacher'])
            ->when($request->class_id, fn ($q, $id) => $q->where('academic_class_id', $id))
            ->orderBy('academic_class_id')->paginate(20)->withQueryString();

        $classes = AcademicClass::orderBy('numeric_order')->get();

        return view('subjects.index', compact('subjects', 'classes'));
    }

    public function create(): View
    {
        return view('subjects.create', [
            'subject' => new Subject(),
            'classes' => AcademicClass::orderBy('numeric_order')->get(),
            'teachers' => User::where('role', 'teacher')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Subject::create($this->validated($request));

        return redirect()->route('subjects.index')->with('success', __('Subject').' '.__('saved.'));
    }

    public function edit(Subject $subject): View
    {
        return view('subjects.create', [
            'subject' => $subject,
            'classes' => AcademicClass::orderBy('numeric_order')->get(),
            'teachers' => User::where('role', 'teacher')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Subject $subject): RedirectResponse
    {
        $subject->update($this->validated($request));

        return redirect()->route('subjects.index')->with('success', __('Subject').' '.__('updated.'));
    }

    public function destroy(Subject $subject): RedirectResponse
    {
        $subject->delete();

        return back()->with('success', __('Subject').' '.__('deleted.'));
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'academic_class_id' => ['required', 'exists:academic_classes,id'],
            'teacher_id' => ['nullable', 'exists:users,id'],
            'name' => ['required', 'string', 'max:255'],
            'name_bn' => ['nullable', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:50'],
            'full_marks' => ['nullable', 'numeric', 'min:1'],
            'pass_marks' => ['nullable', 'numeric', 'min:0'],
        ]) + ['is_active' => $request->boolean('is_active', true)];
    }
}
