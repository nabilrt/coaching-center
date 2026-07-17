<?php

namespace App\Http\Controllers;

use App\Models\AcademicClass;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AcademicClassController extends Controller
{
    public function index(): View
    {
        $classes = AcademicClass::withCount(['students', 'subjects', 'batches'])
            ->orderBy('numeric_order')->paginate(15);

        return view('classes.index', compact('classes'));
    }

    public function create(): View
    {
        return view('classes.create', ['class' => new AcademicClass()]);
    }

    public function store(Request $request): RedirectResponse
    {
        AcademicClass::create($this->validated($request));

        return redirect()->route('classes.index')->with('success', __('Class').' '.__('saved.'));
    }

    public function edit(AcademicClass $class): View
    {
        return view('classes.create', compact('class'));
    }

    public function update(Request $request, AcademicClass $class): RedirectResponse
    {
        $class->update($this->validated($request));

        return redirect()->route('classes.index')->with('success', __('Class').' '.__('updated.'));
    }

    public function destroy(AcademicClass $class): RedirectResponse
    {
        $class->delete();

        return back()->with('success', __('Class').' '.__('deleted.'));
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'name_bn' => ['nullable', 'string', 'max:255'],
            'numeric_order' => ['nullable', 'integer'],
            'monthly_fee' => ['nullable', 'numeric', 'min:0'],
            'admission_fee' => ['nullable', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]) + ['is_active' => $request->boolean('is_active')];
    }
}
