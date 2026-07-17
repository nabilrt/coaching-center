@extends('layouts.app')
@section('title', __('Grades'))

@section('content')
<div class="page-head">
    <h2><i class="bi bi-award"></i> {{ __('Grades') }} <span class="count-badge">{{ $grades->count() }}</span></h2>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">{{ __('Grades') }}</div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>{{ __('Grade') }}</th>
                            <th>{{ __('Range') }}</th>
                            <th>{{ __('GPA') }}</th>
                            <th>{{ __('Remark') }}</th>
                            <th class="text-end">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($grades as $g)
                            <tr>
                                <td><input form="gf{{ $g->id }}" name="name" value="{{ $g->name }}" class="form-control form-control-sm" style="width:90px"></td>
                                <td>
                                    <div class="d-flex align-items-center gap-1">
                                        <input form="gf{{ $g->id }}" type="number" step="0.01" name="min_percentage" value="{{ $g->min_percentage }}" class="form-control form-control-sm" style="width:80px">
                                        <span class="text-muted">-</span>
                                        <input form="gf{{ $g->id }}" type="number" step="0.01" name="max_percentage" value="{{ $g->max_percentage }}" class="form-control form-control-sm" style="width:80px">
                                    </div>
                                </td>
                                <td><input form="gf{{ $g->id }}" type="number" step="0.01" name="gpa_point" value="{{ $g->gpa_point }}" class="form-control form-control-sm" style="width:80px"></td>
                                <td><input form="gf{{ $g->id }}" name="remark" value="{{ $g->remark }}" class="form-control form-control-sm"></td>
                                <td class="text-end">
                                    <button form="gf{{ $g->id }}" type="submit" class="btn btn-sm btn-outline-brand" title="{{ __('Save') }}"><i class="bi bi-check-lg"></i></button>
                                    <button form="gd{{ $g->id }}" type="submit" class="btn btn-sm btn-outline-danger" title="{{ __('Delete') }}"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-3">{{ __('No records found') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Row forms live outside the table (referenced via the form= attribute) so the markup stays valid. --}}
        @foreach($grades as $g)
            <form id="gf{{ $g->id }}" method="POST" action="{{ route('grades.update',$g) }}" class="d-none">@csrf @method('PUT')</form>
            <form id="gd{{ $g->id }}" method="POST" action="{{ route('grades.destroy',$g) }}" class="d-none" onsubmit="return confirm('{{ __('Are you sure?') }}')">@csrf @method('DELETE')</form>
        @endforeach
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">{{ __('Add Grade') }}</div>
            <div class="card-body">
                <form method="POST" action="{{ route('grades.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label required">{{ __('Grade') }}</label>
                        <input name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label">{{ __('Min %') }}</label>
                            <input type="number" step="0.01" name="min_percentage" value="{{ old('min_percentage') }}" class="form-control @error('min_percentage') is-invalid @enderror">
                            @error('min_percentage')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-6">
                            <label class="form-label">{{ __('Max %') }}</label>
                            <input type="number" step="0.01" name="max_percentage" value="{{ old('max_percentage') }}" class="form-control @error('max_percentage') is-invalid @enderror">
                            @error('max_percentage')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('GPA') }}</label>
                        <input type="number" step="0.01" name="gpa_point" value="{{ old('gpa_point') }}" class="form-control @error('gpa_point') is-invalid @enderror">
                        @error('gpa_point')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('Remark') }}</label>
                        <input name="remark" value="{{ old('remark') }}" class="form-control @error('remark') is-invalid @enderror">
                        @error('remark')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn btn-brand w-100"><i class="bi bi-plus-lg"></i> {{ __('Add Grade') }}</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
