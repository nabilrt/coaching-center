<?php

namespace App\Http\Controllers;

use App\Models\AcademicClass;
use App\Models\Batch;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BatchController extends Controller
{
    public function index(): View
    {
        $batches = Batch::with(['academicClass', 'teacher'])
            ->withCount('students')
            ->orderBy('academic_class_id')->paginate(15);

        return view('batches.index', compact('batches'));
    }

    public function create(): View
    {
        return view('batches.create', [
            'batch' => new Batch(),
            'classes' => AcademicClass::orderBy('numeric_order')->get(),
            'teachers' => User::where('role', 'teacher')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Batch::create($this->validated($request));

        return redirect()->route('batches.index')->with('success', __('Batch').' '.__('saved.'));
    }

    public function edit(Batch $batch): View
    {
        return view('batches.create', [
            'batch' => $batch,
            'classes' => AcademicClass::orderBy('numeric_order')->get(),
            'teachers' => User::where('role', 'teacher')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Batch $batch): RedirectResponse
    {
        $batch->update($this->validated($request));

        return redirect()->route('batches.index')->with('success', __('Batch').' '.__('updated.'));
    }

    public function destroy(Batch $batch): RedirectResponse
    {
        $batch->delete();

        return back()->with('success', __('Batch').' '.__('deleted.'));
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'academic_class_id' => ['required', 'exists:academic_classes,id'],
            'teacher_id' => ['nullable', 'exists:users,id'],
            'name' => ['required', 'string', 'max:255'],
            'name_bn' => ['nullable', 'string', 'max:255'],
            'time_slot' => ['nullable', 'string', 'max:255'],
            'days' => ['nullable', 'string', 'max:255'],
            'room' => ['nullable', 'string', 'max:255'],
            'capacity' => ['nullable', 'integer', 'min:1'],
        ]) + ['is_active' => $request->boolean('is_active', true)];
    }
}
