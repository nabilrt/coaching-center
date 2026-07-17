<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GradeController extends Controller
{
    public function index(): View
    {
        $grades = Grade::orderByDesc('min_percentage')->get();

        return view('grades.index', compact('grades'));
    }

    public function store(Request $request): RedirectResponse
    {
        Grade::create($this->validated($request));

        return back()->with('success', __('Grade').' '.__('saved.'));
    }

    public function update(Request $request, Grade $grade): RedirectResponse
    {
        $grade->update($this->validated($request));

        return back()->with('success', __('Grade').' '.__('updated.'));
    }

    public function destroy(Grade $grade): RedirectResponse
    {
        $grade->delete();

        return back()->with('success', __('Grade').' '.__('deleted.'));
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:20'],
            'min_percentage' => ['required', 'numeric', 'between:0,100'],
            'max_percentage' => ['required', 'numeric', 'between:0,100'],
            'gpa_point' => ['required', 'numeric', 'min:0'],
            'remark' => ['nullable', 'string', 'max:100'],
        ]);
    }
}
