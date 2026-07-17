@extends('layouts.app')
@section('title', $batch->exists ? __('Edit Batch') : __('Add Batch'))

@section('content')
<div class="page-head">
    <h2><i class="bi bi-collection"></i> {{ $batch->exists ? __('Edit Batch') : __('Add Batch') }}</h2>
    <div class="spacer"></div>
    <a href="{{ route('batches.index') }}" class="btn btn-outline-brand btn-sm"><i class="bi bi-arrow-left"></i> {{ __('Back') }}</a>
</div>

<form method="POST" action="{{ $batch->exists ? route('batches.update',$batch) : route('batches.store') }}">
    @csrf
    @if($batch->exists) @method('PUT') @endif
    <div class="card">
        <div class="card-header">{{ __('Batch Information') }}</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label required">{{ __('Class') }}</label>
                    <select name="academic_class_id" class="form-select @error('academic_class_id') is-invalid @enderror" required>
                        <option value="">{{ __('Select Class') }}</option>
                        @foreach($classes as $c)
                            <option value="{{ $c->id }}" @selected(old('academic_class_id', $batch->academic_class_id ?? '')==$c->id)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                    @error('academic_class_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('Teacher') }}</label>
                    <select name="teacher_id" class="form-select @error('teacher_id') is-invalid @enderror">
                        <option value="">{{ __('Optional') }}</option>
                        @foreach($teachers as $t)
                            <option value="{{ $t->id }}" @selected(old('teacher_id', $batch->teacher_id ?? '')==$t->id)>{{ $t->name }}</option>
                        @endforeach
                    </select>
                    @error('teacher_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label required">{{ __('Name') }}</label>
                    <input name="name" value="{{ old('name', $batch->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('Name (Bangla)') }}</label>
                    <input name="name_bn" value="{{ old('name_bn', $batch->name_bn ?? '') }}" class="form-control @error('name_bn') is-invalid @enderror">
                    @error('name_bn')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('Time Slot') }}</label>
                    <input name="time_slot" value="{{ old('time_slot', $batch->time_slot ?? '') }}" class="form-control @error('time_slot') is-invalid @enderror">
                    @error('time_slot')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('Days') }}</label>
                    <input name="days" value="{{ old('days', $batch->days ?? '') }}" class="form-control @error('days') is-invalid @enderror">
                    @error('days')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('Room') }}</label>
                    <input name="room" value="{{ old('room', $batch->room ?? '') }}" class="form-control @error('room') is-invalid @enderror">
                    @error('room')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('Capacity') }}</label>
                    <input type="number" name="capacity" value="{{ old('capacity', $batch->capacity ?? '') }}" class="form-control @error('capacity') is-invalid @enderror">
                    @error('capacity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <div class="form-check">
                        <input type="checkbox" name="is_active" value="1" class="form-check-input" id="isActive" @checked(old('is_active', $batch->is_active ?? true))>
                        <label class="form-check-label" for="isActive">{{ __('Active') }}</label>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="mt-3">
        <button type="submit" class="btn btn-brand"><i class="bi bi-check-lg"></i> {{ __('Save') }}</button>
        <a href="{{ route('batches.index') }}" class="btn btn-outline-brand">{{ __('Back') }}</a>
    </div>
</form>
@endsection
