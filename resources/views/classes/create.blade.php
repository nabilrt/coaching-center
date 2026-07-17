@extends('layouts.app')
@section('title', $class->exists ? __('Edit Class') : __('Add Class'))

@section('content')
<div class="page-head">
    <h2><i class="bi bi-diagram-3"></i> {{ $class->exists ? __('Edit Class') : __('Add Class') }}</h2>
    <div class="spacer"></div>
    <a href="{{ route('classes.index') }}" class="btn btn-outline-brand btn-sm"><i class="bi bi-arrow-left"></i> {{ __('Back') }}</a>
</div>

<form method="POST" action="{{ $class->exists ? route('classes.update',$class) : route('classes.store') }}">
    @csrf
    @if($class->exists) @method('PUT') @endif
    <div class="card">
        <div class="card-header">{{ __('Class Information') }}</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label required">{{ __('Name') }}</label>
                    <input name="name" value="{{ old('name', $class->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('Name (Bangla)') }}</label>
                    <input name="name_bn" value="{{ old('name_bn', $class->name_bn ?? '') }}" class="form-control @error('name_bn') is-invalid @enderror">
                    @error('name_bn')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('Order') }}</label>
                    <input type="number" name="numeric_order" value="{{ old('numeric_order', $class->numeric_order ?? '') }}" class="form-control @error('numeric_order') is-invalid @enderror">
                    @error('numeric_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6"></div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('Monthly Fee') }}</label>
                    <input type="number" step="0.01" name="monthly_fee" value="{{ old('monthly_fee', $class->monthly_fee ?? '') }}" class="form-control @error('monthly_fee') is-invalid @enderror">
                    @error('monthly_fee')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('Admission Fee') }}</label>
                    <input type="number" step="0.01" name="admission_fee" value="{{ old('admission_fee', $class->admission_fee ?? '') }}" class="form-control @error('admission_fee') is-invalid @enderror">
                    @error('admission_fee')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label">{{ __('Description') }}</label>
                    <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $class->description ?? '') }}</textarea>
                    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <div class="form-check">
                        <input type="checkbox" name="is_active" value="1" class="form-check-input" id="isActive" @checked(old('is_active', $class->is_active ?? true))>
                        <label class="form-check-label" for="isActive">{{ __('Active') }}</label>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="mt-3">
        <button type="submit" class="btn btn-brand"><i class="bi bi-check-lg"></i> {{ __('Save') }}</button>
        <a href="{{ route('classes.index') }}" class="btn btn-outline-brand">{{ __('Back') }}</a>
    </div>
</form>
@endsection
