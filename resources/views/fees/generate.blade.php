@extends('layouts.app')
@section('title', __('Generate Invoices'))

@section('content')
<div class="page-head">
    <h2><i class="bi bi-lightning-charge"></i> {{ __('Generate Invoices') }}</h2>
    <div class="spacer"></div>
    <a href="{{ route('fees.index') }}" class="btn btn-outline-brand btn-sm"><i class="bi bi-arrow-left"></i> {{ __('Back') }}</a>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="alert alert-info d-flex align-items-start gap-2">
            <i class="bi bi-info-circle-fill mt-1"></i>
            <div>{{ __('This bulk-generates monthly fee invoices for the selected class (or all classes). Students who already have an invoice for the chosen month are skipped, and each student\'s effective monthly fee is used.') }}</div>
        </div>

        <form method="POST" action="{{ route('fees.generate') }}">
            @csrf
            <div class="card">
                <div class="card-header">{{ __('Options') }}</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ __('Class') }}</label>
                            <select name="academic_class_id" class="form-select @error('academic_class_id') is-invalid @enderror">
                                <option value="">{{ __('All Classes') }}</option>
                                @foreach($classes as $c)
                                    <option value="{{ $c->id }}" @selected(old('academic_class_id')==$c->id)>{{ $c->localizedName() }}</option>
                                @endforeach
                            </select>
                            @error('academic_class_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">{{ __('Period Month') }}</label>
                            <select name="period_month" class="form-select @error('period_month') is-invalid @enderror" required>
                                <option value="">--</option>
                                @for($m=1;$m<=12;$m++)
                                    <option value="{{ $m }}" @selected(old('period_month', now()->month)==$m)>{{ date('F', mktime(0,0,0,$m,1)) }}</option>
                                @endfor
                            </select>
                            @error('period_month')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">{{ __('Period Year') }}</label>
                            <input type="number" name="period_year" value="{{ old('period_year', now()->year) }}" class="form-control @error('period_year') is-invalid @enderror" required>
                            @error('period_year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('Due Date') }}</label>
                            <input type="date" name="due_date" value="{{ old('due_date') }}" class="form-control @error('due_date') is-invalid @enderror">
                            @error('due_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-3">
                <button type="submit" class="btn btn-brand py-2"><i class="bi bi-lightning-charge"></i> {{ __('Generate Invoices') }}</button>
            </div>
        </form>
    </div>
</div>
@endsection
