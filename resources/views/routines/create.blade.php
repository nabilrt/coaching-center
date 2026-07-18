@extends('layouts.app')
@section('title', $routine->exists ? __('Edit Routine Slot') : __('Add Routine Slot'))

@section('content')
@php
    use App\Models\RoutineSlot;
    $classId = old('academic_class_id', $routine->academic_class_id);
    $timeVal = fn ($v) => $v ? \Illuminate\Support\Carbon::parse($v)->format('H:i') : '';
@endphp

<div class="page-head">
    <h2><i class="bi bi-calendar3-week"></i> {{ $routine->exists ? __('Edit Routine Slot') : __('Add Routine Slot') }}</h2>
    <div class="spacer"></div>
    <a href="{{ route('routines.index') }}" class="btn btn-outline-brand btn-sm"><i class="bi bi-arrow-left"></i> {{ __('Back') }}</a>
</div>

<form method="POST" action="{{ $routine->exists ? route('routines.update',$routine) : route('routines.store') }}">
    @csrf
    @if($routine->exists) @method('PUT') @endif

    <div class="card">
        <div class="card-header">{{ __('Slot Information') }}</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label required">{{ __('Class') }}</label>
                    <select name="academic_class_id" id="classSel" class="form-select @error('academic_class_id') is-invalid @enderror" required>
                        <option value="">{{ __('Select Class') }}</option>
                        @foreach($classes as $c)
                            <option value="{{ $c->id }}" @selected($classId==$c->id)>{{ $c->localizedName() }}</option>
                        @endforeach
                    </select>
                    @error('academic_class_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('Batch') }}</label>
                    <select name="batch_id" id="batchSel" class="form-select @error('batch_id') is-invalid @enderror">
                        <option value="">{{ __('Whole class') }}</option>
                    </select>
                    <div class="form-text">{{ __('Leave empty if the whole class attends together.') }}</div>
                    @error('batch_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('Subject') }}</label>
                    <select name="subject_id" id="subjectSel" class="form-select @error('subject_id') is-invalid @enderror">
                        <option value="">{{ __('Optional') }}</option>
                    </select>
                    @error('subject_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label required">{{ __('Day') }}</label>
                    <select name="day_of_week" class="form-select @error('day_of_week') is-invalid @enderror" required>
                        @foreach(RoutineSlot::WEEK_ORDER as $day)
                            <option value="{{ $day }}" @selected(old('day_of_week', $routine->day_of_week)==$day)>{{ __(RoutineSlot::DAYS[$day]) }}</option>
                        @endforeach
                    </select>
                    @error('day_of_week')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label required">{{ __('Start Time') }}</label>
                    <input type="time" name="start_time" value="{{ old('start_time', $timeVal($routine->start_time)) }}" class="form-control @error('start_time') is-invalid @enderror" required>
                    @error('start_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label required">{{ __('End Time') }}</label>
                    <input type="time" name="end_time" value="{{ old('end_time', $timeVal($routine->end_time)) }}" class="form-control @error('end_time') is-invalid @enderror" required>
                    @error('end_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">{{ __('Teacher') }}</label>
                    <select name="teacher_id" class="form-select @error('teacher_id') is-invalid @enderror">
                        <option value="">{{ __('Optional') }}</option>
                        @foreach($teachers as $t)
                            <option value="{{ $t->id }}" @selected(old('teacher_id', $routine->teacher_id)==$t->id)>{{ $t->name }}</option>
                        @endforeach
                    </select>
                    @error('teacher_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('Room') }}</label>
                    <input name="room" value="{{ old('room', $routine->room) }}" class="form-control @error('room') is-invalid @enderror" placeholder="{{ __('e.g.') }} 101">
                    @error('room')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('Note') }}</label>
                    <input name="note" value="{{ old('note', $routine->note) }}" class="form-control @error('note') is-invalid @enderror">
                    @error('note')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-12">
                    <div class="form-check">
                        <input type="checkbox" name="is_active" value="1" class="form-check-input" id="isActive" @checked(old('is_active', $routine->is_active ?? true))>
                        <label class="form-check-label" for="isActive">{{ __('Active') }}</label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="alert alert-info mt-3 mb-0">
        <i class="bi bi-shield-check"></i>
        {{ __('The routine is checked on save — a teacher, room or batch can never be booked twice at the same time.') }}
    </div>

    <div class="mt-3">
        <button type="submit" class="btn btn-brand"><i class="bi bi-check-lg"></i> {{ __('Save') }}</button>
        <a href="{{ route('routines.index') }}" class="btn btn-outline-brand">{{ __('Cancel') }}</a>
    </div>
</form>
@endsection

@push('scripts')
<script>
    const SUBJECTS = @json($subjectsByClass);
    const BATCHES  = @json($batchesByClass);

    const classSel   = document.getElementById('classSel');
    const batchSel   = document.getElementById('batchSel');
    const subjectSel = document.getElementById('subjectSel');

    const selectedBatch   = @json((string) old('batch_id', $routine->batch_id ?? ''));
    const selectedSubject = @json((string) old('subject_id', $routine->subject_id ?? ''));

    function fill(select, items, placeholder, selected) {
        select.innerHTML = '<option value="">' + placeholder + '</option>';
        (items || []).forEach(item => {
            const opt = new Option(item.name, item.id);
            opt.selected = String(item.id) === String(selected);
            select.add(opt);
        });
    }

    function refresh() {
        const id = classSel.value;
        fill(batchSel, BATCHES[id], @json(__('Whole class')), selectedBatch);
        fill(subjectSel, SUBJECTS[id], @json(__('Optional')), selectedSubject);
    }

    classSel.addEventListener('change', refresh);
    refresh();
</script>
@endpush
