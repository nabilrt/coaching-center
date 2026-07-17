@extends('layouts.app')
@section('title', __('Roll Assignment'))

@section('content')
<div class="page-head">
    <h2><i class="bi bi-123"></i> {{ __('Roll Assignment') }}</h2>
</div>

<div class="card mb-3">
    <div class="card-header">{{ __('Select') }}</div>
    <div class="card-body">
        <form method="GET" action="{{ route('rolls.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label required">{{ __('Class') }}</label>
                <select name="class_id" class="form-select" required>
                    <option value="">{{ __('Select Class') }}</option>
                    @foreach($classes as $c)
                        <option value="{{ $c->id }}" @selected(request('class_id')==$c->id)>{{ $c->localizedName() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">{{ __('Batch') }}</label>
                <select name="batch_id" class="form-select">
                    <option value="">{{ __('All') }}</option>
                    @foreach($batches as $b)
                        <option value="{{ $b->id }}" @selected(request('batch_id')==$b->id)>{{ $b->localizedName() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-brand"><i class="bi bi-search"></i> {{ __('Load Students') }}</button>
            </div>
        </form>
    </div>
</div>

@if($students->isNotEmpty())
<div class="card mb-3">
    <div class="card-header">{{ __('Auto Assign') }}</div>
    <div class="card-body">
        <form method="POST" action="{{ route('rolls.auto') }}" class="row g-2 align-items-end">
            @csrf
            <input type="hidden" name="class_id" value="{{ request()->class_id }}">
            <input type="hidden" name="batch_id" value="{{ request()->batch_id }}">
            <div class="col-md-4">
                <label class="form-label">{{ __('Order By') }}</label>
                <select name="order_by" class="form-select">
                    <option value="name">{{ __('Name') }}</option>
                    <option value="name_bn">{{ __('Name (Bangla)') }}</option>
                    <option value="admission_date">{{ __('Admission Date') }}</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">{{ __('Start From') }}</label>
                <input type="number" name="start_from" value="1" class="form-control">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-brand"><i class="bi bi-magic"></i> {{ __('Auto Assign Rolls') }}</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">{{ __('Manual') }}</div>
    <form method="POST" action="{{ route('rolls.save') }}">
        @csrf
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>{{ __('Student ID') }}</th>
                        <th>{{ __('Name') }}</th>
                        <th>{{ __('Class') }}</th>
                        <th style="width:160px;">{{ __('Roll') }}</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($students as $s)
                    <tr>
                        <td>{{ $s->student_id }}</td>
                        <td>{{ $s->localizedName() }}</td>
                        <td>{{ $s->academicClass?->localizedName() }}</td>
                        <td><input type="text" name="rolls[{{ $s->id }}]" value="{{ $s->roll }}" class="form-control form-control-sm"></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-body">
            <button type="submit" class="btn btn-brand"><i class="bi bi-check-lg"></i> {{ __('Save Rolls') }}</button>
        </div>
    </form>
</div>
@endif
@endsection
