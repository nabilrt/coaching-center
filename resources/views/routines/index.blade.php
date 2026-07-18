@extends('layouts.app')
@section('title', __('Class Routine'))

@section('content')
@php
    use App\Models\RoutineSlot;
    // Stable per-class hue so the same class keeps its colour across the grid.
    $hue = fn ($id) => (int) fmod(crc32('class'.$id), 360);
@endphp

<div class="page-head">
    <h2><i class="bi bi-calendar3-week"></i> {{ __('Class Routine') }} <span class="count-badge">{{ $slots->count() }}</span></h2>
    <div class="spacer"></div>
    <a href="{{ route('routines.print', request()->query()) }}" target="_blank" class="btn btn-outline-brand btn-sm" title="{{ __('Printable wall chart') }}"><i class="bi bi-printer"></i> {{ __('Print') }}</a>
    @can('routines.manage')
        <a href="{{ route('routines.create') }}" class="btn btn-brand btn-sm"><i class="bi bi-plus-lg"></i> {{ __('Add Slot') }}</a>
    @endcan
</div>

@if($conflicts->isNotEmpty())
    <div class="alert alert-danger">
        <div class="fw-semibold mb-2"><i class="bi bi-exclamation-octagon-fill"></i> {{ __('Existing conflicts detected') }} ({{ $conflicts->count() }})</div>
        <ul class="mb-0 small">
            @foreach($conflicts as $c)
                <li>
                    {{ __($c['a']->dayName()) }} {{ $c['a']->timeLabel() }} —
                    <strong>{{ $c['a']->subject?->localizedName() ?? $c['a']->academicClass?->localizedName() }}</strong>
                    {{ __('clashes with') }}
                    <strong>{{ $c['b']->subject?->localizedName() ?? $c['b']->academicClass?->localizedName() }}</strong>
                    <span class="text-muted">({{ __('same') }} {{ collect($c['reasons'])->map(fn($r) => __($r))->implode(', ') }})</span>
                </li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Filters --}}
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('routines.index') }}" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label">{{ __('Class') }}</label>
                <select name="class_id" class="form-select">
                    <option value="">{{ __('All') }}</option>
                    @foreach($classes as $c)
                        <option value="{{ $c->id }}" @selected(request('class_id')==$c->id)>{{ $c->localizedName() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">{{ __('Teacher') }}</label>
                <select name="teacher_id" class="form-select">
                    <option value="">{{ __('All') }}</option>
                    @foreach($teachers as $t)
                        <option value="{{ $t->id }}" @selected(request('teacher_id')==$t->id)>{{ $t->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">{{ __('Room') }}</label>
                <select name="room" class="form-select">
                    <option value="">{{ __('All') }}</option>
                    @foreach($rooms as $r)
                        <option value="{{ $r }}" @selected(request('room')===$r)>{{ $r }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-outline-brand flex-fill"><i class="bi bi-funnel"></i> {{ __('Filter') }}</button>
                <a href="{{ route('routines.index') }}" class="btn btn-light" title="{{ __('Reset') }}"><i class="bi bi-arrow-counterclockwise"></i></a>
            </div>
        </form>
    </div>
</div>

{{-- Weekly grid --}}
<div class="card">
    <div class="card-header">{{ __('Weekly Grid') }}</div>
    <div class="card-body p-0">
        @if(count($grid['periods']))
            <div class="routine-scroll">
                <table class="routine-grid">
                    <thead>
                        <tr>
                            <th class="period-col">{{ __('Time') }}</th>
                            @foreach(RoutineSlot::WEEK_ORDER as $day)
                                <th>{{ __(RoutineSlot::DAYS[$day]) }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($grid['periods'] as $p)
                        <tr>
                            <th class="period-col">{{ $p['label'] }}</th>
                            @foreach(RoutineSlot::WEEK_ORDER as $day)
                                <td>
                                    @foreach($grid['cells'][$p['key']][$day] as $slot)
                                        <div class="slot" style="--h: {{ $hue($slot->academic_class_id) }}">
                                            <div class="s-sub">{{ $slot->subject?->localizedName() ?? $slot->academicClass?->localizedName() }}</div>
                                            <div class="s-meta">
                                                <span><i class="bi bi-diagram-3"></i>{{ $slot->academicClass?->localizedName() }}@if($slot->batch) / {{ $slot->batch->localizedName() }}@endif</span>
                                                @if($slot->teacher)<span><i class="bi bi-person"></i>{{ $slot->teacher->name }}</span>@endif
                                                @if($slot->room)<span><i class="bi bi-door-open"></i>{{ $slot->room }}</span>@endif
                                            </div>
                                            @can('routines.manage')
                                                <div class="s-act">
                                                    <a href="{{ route('routines.edit',$slot) }}" title="{{ __('Edit') }}"><i class="bi bi-pencil"></i></a>
                                                    <button type="submit" form="rd{{ $slot->id }}" title="{{ __('Delete') }}"><i class="bi bi-trash"></i></button>
                                                </div>
                                            @endcan
                                        </div>
                                    @endforeach
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center text-muted py-5">
                <i class="bi bi-calendar-x" style="font-size:34px;opacity:.4"></i>
                <div class="mt-2">{{ __('No routine slots yet.') }}</div>
                @can('routines.manage')
                    <a href="{{ route('routines.create') }}" class="btn btn-brand btn-sm mt-3"><i class="bi bi-plus-lg"></i> {{ __('Add Slot') }}</a>
                @endcan
            </div>
        @endif
    </div>
</div>

@can('routines.manage')
    {{-- Delete forms live outside the grid so the table markup stays valid. --}}
    @foreach($slots as $slot)
        <form id="rd{{ $slot->id }}" method="POST" action="{{ route('routines.destroy',$slot) }}" class="d-none" onsubmit="return confirm('{{ __('Are you sure?') }}')">@csrf @method('DELETE')</form>
    @endforeach
@endcan

<style>
    .routine-scroll { overflow-x: auto; }
    .routine-grid { width: 100%; border-collapse: separate; border-spacing: 0; min-width: 900px; }
    .routine-grid th, .routine-grid td { border-bottom: 1px solid var(--line); border-right: 1px solid var(--line); vertical-align: top; }
    .routine-grid thead th {
        background: var(--brand-tint); color: var(--brand); font-size: 11.5px; text-transform: uppercase;
        letter-spacing: .04em; padding: 11px 14px; text-align: center; position: sticky; top: 0; z-index: 2;
    }
    .routine-grid tbody td { padding: 8px; width: 13.5%; }
    .period-col {
        width: 5.5%; min-width: 130px; background: #fff; font-size: 12px; font-weight: 600; color: var(--brand);
        white-space: nowrap; padding: 12px 14px !important; text-align: left !important; position: sticky; left: 0; z-index: 1;
    }
    .routine-grid thead .period-col { z-index: 3; background: var(--brand-tint); }
    .routine-grid tr:last-child th, .routine-grid tr:last-child td { border-bottom: 0; }
    .routine-grid th:last-child, .routine-grid td:last-child { border-right: 0; }

    .slot {
        position: relative; border-radius: 10px; padding: 9px 10px; margin-bottom: 7px;
        background: hsl(var(--h) 62% 97%); border: 1px solid hsl(var(--h) 45% 86%);
        border-left: 3px solid hsl(var(--h) 55% 55%);
    }
    .slot:last-child { margin-bottom: 0; }
    .slot .s-sub { font-size: 13px; font-weight: 650; color: #223038; line-height: 1.25; padding-right: 34px; }
    .slot .s-meta { display: flex; flex-direction: column; gap: 2px; margin-top: 5px; font-size: 11.5px; color: var(--muted); }
    .slot .s-meta span { display: inline-flex; align-items: center; gap: 4px; }
    .slot .s-act { position: absolute; top: 6px; right: 6px; display: flex; gap: 2px; opacity: 0; transition: opacity .15s; }
    .slot:hover .s-act { opacity: 1; }
    .slot .s-act a, .slot .s-act button {
        border: 0; background: #fff; color: var(--muted); border-radius: 6px; width: 22px; height: 22px;
        display: grid; place-items: center; font-size: 11px; padding: 0; box-shadow: 0 1px 3px rgba(0,0,0,.12);
    }
    .slot .s-act a:hover { color: var(--brand); }
    .slot .s-act button:hover { color: var(--danger); }
</style>
@endsection
