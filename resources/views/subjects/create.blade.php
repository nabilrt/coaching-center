@extends('layouts.app')
@section('title', $subject->exists ? __('Edit Subject') : __('Add Subject'))

@section('content')
<div class="page-head">
    <h2><i class="bi bi-journals"></i> {{ $subject->exists ? __('Edit Subject') : __('Add Subject') }}</h2>
    <div class="spacer"></div>
    <a href="{{ route('subjects.index') }}" class="btn btn-outline-brand btn-sm"><i class="bi bi-arrow-left"></i> {{ __('Back') }}</a>
</div>

<form method="POST" action="{{ $subject->exists ? route('subjects.update',$subject) : route('subjects.store') }}">
    @csrf
    @if($subject->exists) @method('PUT') @endif
    <div class="card">
        <div class="card-header">{{ __('Subject Information') }}</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label required">{{ __('Class') }}</label>
                    <select name="academic_class_id" class="form-select @error('academic_class_id') is-invalid @enderror" required>
                        <option value="">{{ __('Select Class') }}</option>
                        @foreach($classes as $c)
                            <option value="{{ $c->id }}" @selected(old('academic_class_id', $subject->academic_class_id ?? '')==$c->id)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                    @error('academic_class_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('Teacher') }}</label>
                    <select name="teacher_id" class="form-select @error('teacher_id') is-invalid @enderror">
                        <option value="">{{ __('Optional') }}</option>
                        @foreach($teachers as $t)
                            <option value="{{ $t->id }}" @selected(old('teacher_id', $subject->teacher_id ?? '')==$t->id)>{{ $t->name }}</option>
                        @endforeach
                    </select>
                    @error('teacher_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label required">{{ __('Name') }}</label>
                    <input name="name" value="{{ old('name', $subject->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('Name (Bangla)') }}</label>
                    <input name="name_bn" value="{{ old('name_bn', $subject->name_bn ?? '') }}" class="form-control @error('name_bn') is-invalid @enderror">
                    @error('name_bn')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('Code') }}</label>
                    <input name="code" value="{{ old('code', $subject->code ?? '') }}" class="form-control @error('code') is-invalid @enderror">
                    @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('Full Marks') }}</label>
                    <input type="number" name="full_marks" value="{{ old('full_marks', $subject->full_marks ?? 100) }}" class="form-control @error('full_marks') is-invalid @enderror">
                    @error('full_marks')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('Pass Marks') }}</label>
                    <input type="number" name="pass_marks" value="{{ old('pass_marks', $subject->pass_marks ?? 33) }}" class="form-control @error('pass_marks') is-invalid @enderror">
                    @error('pass_marks')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <div class="form-check">
                        <input type="checkbox" name="is_active" value="1" class="form-check-input" id="isActive" @checked(old('is_active', $subject->is_active ?? true))>
                        <label class="form-check-label" for="isActive">{{ __('Active') }}</label>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="mt-3">
        <button type="submit" class="btn btn-brand"><i class="bi bi-check-lg"></i> {{ __('Save') }}</button>
        <a href="{{ route('subjects.index') }}" class="btn btn-outline-brand">{{ __('Back') }}</a>
    </div>
</form>
@endsection
