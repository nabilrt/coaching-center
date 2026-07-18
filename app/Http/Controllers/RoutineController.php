<?php

namespace App\Http\Controllers;

use App\Models\AcademicClass;
use App\Models\Batch;
use App\Models\RoutineSlot;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

/**
 * Weekly class routine. Every write goes through conflict detection so a
 * teacher, room or batch can never be double-booked.
 */
class RoutineController extends Controller
{
    public function index(Request $request): View
    {
        $slots = $this->filtered($request);

        return view('routines.index', [
            'grid' => $this->grid($slots),
            'slots' => $slots,
            'conflicts' => RoutineSlot::auditConflicts(),
            'classes' => AcademicClass::orderBy('numeric_order')->get(),
            'teachers' => User::where('role', 'teacher')->orderBy('name')->get(),
            'rooms' => $this->rooms(),
        ]);
    }

    /** Printable wall-chart version of whatever the filters select. */
    public function print(Request $request): View
    {
        $slots = $this->filtered($request);

        return view('routines.print', [
            'grid' => $this->grid($slots),
            'heading' => $this->heading($request),
        ]);
    }

    public function create(Request $request): View
    {
        return view('routines.create', $this->formData(new RoutineSlot([
            'day_of_week' => $request->integer('day', 6),
            'is_active' => true,
        ])));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $conflicts = RoutineSlot::conflictsFor($data);
        if ($conflicts->isNotEmpty()) {
            return back()->withInput()->with('error', $this->conflictMessage($conflicts));
        }

        RoutineSlot::create($data);

        return redirect()->route('routines.index')->with('success', __('Routine slot added.'));
    }

    public function edit(RoutineSlot $routine): View
    {
        return view('routines.create', $this->formData($routine));
    }

    public function update(Request $request, RoutineSlot $routine): RedirectResponse
    {
        $data = $this->validated($request);

        $conflicts = RoutineSlot::conflictsFor($data, $routine->id);
        if ($conflicts->isNotEmpty()) {
            return back()->withInput()->with('error', $this->conflictMessage($conflicts));
        }

        $routine->update($data);

        return redirect()->route('routines.index')->with('success', __('Routine slot updated.'));
    }

    public function destroy(RoutineSlot $routine): RedirectResponse
    {
        $routine->delete();

        return back()->with('success', __('Routine slot deleted.'));
    }

    /** @return \Illuminate\Database\Eloquent\Collection<int, RoutineSlot> */
    private function filtered(Request $request)
    {
        return RoutineSlot::with(['academicClass', 'batch', 'subject', 'teacher'])
            ->when($request->class_id, fn ($q, $id) => $q->where('academic_class_id', $id))
            ->when($request->teacher_id, fn ($q, $id) => $q->where('teacher_id', $id))
            ->when($request->room, fn ($q, $r) => $q->where('room', $r))
            ->orderBy('start_time')
            ->get();
    }

    /**
     * Bucket slots into a period × weekday grid.
     *
     * @return array{periods: array<int, array{key: string, label: string}>, cells: array<string, array<int, Collection>>}
     */
    private function grid(Collection|\Illuminate\Database\Eloquent\Collection $slots): array
    {
        $periods = $slots->sortBy(fn ($s) => RoutineSlot::normalizeTime($s->start_time))
            ->unique(fn ($s) => $s->periodKey())
            ->map(fn ($s) => ['key' => $s->periodKey(), 'label' => $s->timeLabel()])
            ->values()->all();

        $cells = [];
        foreach ($periods as $p) {
            foreach (RoutineSlot::WEEK_ORDER as $day) {
                $cells[$p['key']][$day] = $slots
                    ->filter(fn ($s) => $s->periodKey() === $p['key'] && $s->day_of_week === $day)
                    ->values();
            }
        }

        return ['periods' => $periods, 'cells' => $cells];
    }

    /** Distinct room names already in use, for the filter dropdown. */
    private function rooms(): Collection
    {
        return RoutineSlot::whereNotNull('room')->where('room', '!=', '')
            ->distinct()->orderBy('room')->pluck('room');
    }

    private function heading(Request $request): string
    {
        if ($request->class_id && $class = AcademicClass::find($request->class_id)) {
            return $class->localizedName();
        }
        if ($request->teacher_id && $teacher = User::find($request->teacher_id)) {
            return $teacher->name;
        }
        if ($request->room) {
            return __('Room').': '.$request->room;
        }

        return __('All Classes');
    }

    /** @return array<string, mixed> */
    private function formData(RoutineSlot $routine): array
    {
        $classes = AcademicClass::orderBy('numeric_order')->get();
        $subjects = Subject::orderBy('name')->get();
        $batches = Batch::orderBy('name')->get();

        // Precomputed per-class lookups keep the Blade @json calls simple.
        $subjectsByClass = [];
        $batchesByClass = [];
        foreach ($classes as $class) {
            $subjectsByClass[$class->id] = $subjects->where('academic_class_id', $class->id)
                ->map(fn ($s) => ['id' => $s->id, 'name' => $s->localizedName()])->values();
            $batchesByClass[$class->id] = $batches->where('academic_class_id', $class->id)
                ->map(fn ($b) => ['id' => $b->id, 'name' => $b->localizedName()])->values();
        }

        return [
            'routine' => $routine,
            'classes' => $classes,
            'teachers' => User::where('role', 'teacher')->orderBy('name')->get(),
            'subjectsByClass' => $subjectsByClass,
            'batchesByClass' => $batchesByClass,
        ];
    }

    /** @return array<string, mixed> */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'academic_class_id' => ['required', 'exists:academic_classes,id'],
            'batch_id' => ['nullable', 'exists:batches,id'],
            'subject_id' => ['nullable', 'exists:subjects,id'],
            'teacher_id' => ['nullable', 'exists:users,id'],
            'day_of_week' => ['required', 'integer', 'between:0,6'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'room' => ['nullable', 'string', 'max:255'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $data['start_time'] = RoutineSlot::normalizeTime($data['start_time']);
        $data['end_time'] = RoutineSlot::normalizeTime($data['end_time']);
        $data['is_active'] = $request->boolean('is_active', true);

        return $data;
    }

    /** Turn clash records into one readable sentence for the user. */
    private function conflictMessage(Collection $conflicts): string
    {
        $labels = ['teacher' => __('teacher'), 'room' => __('room'), 'batch' => __('batch')];

        $lines = $conflicts->map(function ($c) use ($labels) {
            $slot = $c['slot'];
            $why = collect($c['reasons'])->map(fn ($r) => $labels[$r] ?? $r)->implode(', ');

            return sprintf(
                '%s %s — %s%s (%s: %s)',
                __($slot->dayName()),
                $slot->timeLabel(),
                $slot->academicClass?->localizedName(),
                $slot->batch ? ' / '.$slot->batch->localizedName() : '',
                __('same'),
                $why
            );
        })->implode(' · ');

        return __('Scheduling conflict — this slot overlaps:').' '.$lines;
    }
}
