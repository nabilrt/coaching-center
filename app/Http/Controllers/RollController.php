<?php

namespace App\Http\Controllers;

use App\Models\AcademicClass;
use App\Models\Batch;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RollController extends Controller
{
    public function index(Request $request): View
    {
        $classes = AcademicClass::orderBy('numeric_order')->get();
        $batches = Batch::orderBy('name')->get();

        $students = collect();
        if ($request->filled('class_id')) {
            $students = Student::where('academic_class_id', $request->class_id)
                ->when($request->batch_id, fn ($q, $id) => $q->where('batch_id', $id))
                ->where('status', 'active')
                ->orderByRaw('CAST(roll AS UNSIGNED)')
                ->orderBy('name')
                ->get();
        }

        return view('rolls.index', compact('classes', 'batches', 'students'));
    }

    /** Bulk auto-assign roll numbers, ordered by name or existing roll. */
    public function auto(Request $request): RedirectResponse
    {
        $request->validate([
            'class_id' => ['required', 'exists:academic_classes,id'],
            'order_by' => ['nullable', 'in:name,name_bn,admission_date'],
            'start_from' => ['nullable', 'integer', 'min:1'],
        ]);

        $orderBy = $request->input('order_by', 'name');
        $start = (int) $request->input('start_from', 1);

        $students = Student::where('academic_class_id', $request->class_id)
            ->when($request->batch_id, fn ($q, $id) => $q->where('batch_id', $id))
            ->where('status', 'active')
            ->orderBy($orderBy)
            ->get();

        foreach ($students as $i => $student) {
            $student->update(['roll' => (string) ($start + $i)]);
        }

        return back()->with('success', __('Roll numbers assigned to :count students.', ['count' => $students->count()]));
    }

    /** Save manually-edited roll numbers. */
    public function save(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'rolls' => ['required', 'array'],
            'rolls.*' => ['nullable', 'string', 'max:50'],
        ]);

        foreach ($data['rolls'] as $studentId => $roll) {
            Student::where('id', $studentId)->update(['roll' => $roll]);
        }

        return back()->with('success', __('Roll numbers updated.'));
    }
}
