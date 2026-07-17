@extends('layouts.app')
@section('title', __('Add Invoice'))

@section('content')
<div class="page-head">
    <h2><i class="bi bi-receipt"></i> {{ __('Add Invoice') }}</h2>
    <div class="spacer"></div>
    <a href="{{ route('fees.index') }}" class="btn btn-outline-brand btn-sm"><i class="bi bi-arrow-left"></i> {{ __('Back') }}</a>
</div>

<form method="POST" action="{{ route('fees.store') }}">
    @csrf
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">{{ __('Invoice Details') }}</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label required">{{ __('Student') }}</label>
                            <select name="student_id" class="form-select @error('student_id') is-invalid @enderror" required>
                                <option value="">{{ __('Select Student') }}</option>
                                @foreach($students as $s)
                                    <option value="{{ $s->id }}" @selected(old('student_id')==$s->id)>{{ $s->localizedName() }} ({{ $s->student_id }})</option>
                                @endforeach
                            </select>
                            @error('student_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">{{ __('Title') }}</label>
                            <input name="title" value="{{ old('title') }}" class="form-control @error('title') is-invalid @enderror" required>
                            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('Period Month') }}</label>
                            <select name="period_month" class="form-select @error('period_month') is-invalid @enderror">
                                <option value="">--</option>
                                @for($m=1;$m<=12;$m++)
                                    <option value="{{ $m }}" @selected(old('period_month')==$m)>{{ date('F', mktime(0,0,0,$m,1)) }}</option>
                                @endfor
                            </select>
                            @error('period_month')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('Period Year') }}</label>
                            <input type="number" name="period_year" value="{{ old('period_year', now()->year) }}" class="form-control @error('period_year') is-invalid @enderror">
                            @error('period_year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label required">{{ __('Amount') }}</label>
                            <input type="number" step="0.01" name="amount" value="{{ old('amount') }}" class="form-control @error('amount') is-invalid @enderror" required>
                            @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('Discount') }}</label>
                            <input type="number" step="0.01" name="discount" value="{{ old('discount', 0) }}" class="form-control @error('discount') is-invalid @enderror">
                            @error('discount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('Fine') }}</label>
                            <input type="number" step="0.01" name="fine" value="{{ old('fine', 0) }}" class="form-control @error('fine') is-invalid @enderror">
                            @error('fine')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('Due Date') }}</label>
                            <input type="date" name="due_date" value="{{ old('due_date') }}" class="form-control @error('due_date') is-invalid @enderror">
                            @error('due_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">{{ __('Note') }}</label>
                            <textarea name="note" rows="3" class="form-control @error('note') is-invalid @enderror">{{ old('note') }}</textarea>
                            @error('note')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body d-grid gap-2">
                    <button type="submit" class="btn btn-brand py-2"><i class="bi bi-check-lg"></i> {{ __('Save') }}</button>
                    <a href="{{ route('fees.index') }}" class="btn btn-outline-brand"><i class="bi bi-arrow-left"></i> {{ __('Back') }}</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
