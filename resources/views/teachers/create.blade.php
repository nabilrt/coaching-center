@extends('layouts.app')
@section('title', $teacher->exists ? __('Edit Teacher') : __('Add Teacher'))

@section('content')
<div class="page-head">
    <h2><i class="bi bi-person-workspace"></i> {{ $teacher->exists ? __('Edit Teacher') : __('Add Teacher') }}</h2>
    <div class="spacer"></div>
    <a href="{{ route('teachers.index') }}" class="btn btn-outline-brand btn-sm"><i class="bi bi-arrow-left"></i> {{ __('Back') }}</a>
</div>

<form method="POST" action="{{ $teacher->exists ? route('teachers.update',$teacher) : route('teachers.store') }}" enctype="multipart/form-data">
    @csrf
    @if($teacher->exists) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">{{ __('Teacher Information') }}</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label required">{{ __('Name') }}</label>
                            <input name="name" value="{{ old('name', $teacher->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">{{ __('Email') }}</label>
                            <input type="email" name="email" value="{{ old('email', $teacher->email) }}" class="form-control @error('email') is-invalid @enderror" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('Phone') }}</label>
                            <input name="phone" value="{{ old('phone', $teacher->phone) }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('Designation') }}</label>
                            <input name="designation" value="{{ old('designation', $teacher->designation) }}" class="form-control" placeholder="{{ __('e.g. Senior Teacher') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('Qualification') }}</label>
                            <input name="qualification" value="{{ old('qualification', $teacher->qualification) }}" class="form-control" placeholder="{{ __('e.g. M.Sc. in Physics') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('Joining Date') }}</label>
                            <input type="date" name="joining_date" value="{{ old('joining_date', optional($teacher->joining_date)->format('Y-m-d')) }}" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label">{{ __('Address') }}</label>
                            <input name="address" value="{{ old('address', $teacher->address) }}" class="form-control">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-header">{{ __('Login & Photo') }}</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label {{ $teacher->exists ? '' : 'required' }}">{{ __('Password') }}</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" @if(!$teacher->exists) required @endif>
                        @if($teacher->exists)<div class="form-text">{{ __('Leave blank to keep current') }}</div>@endif
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('Photo') }}</label>
                        @if($teacher->exists && $teacher->photo)
                            <div class="mb-2"><img src="{{ asset('storage/'.$teacher->photo) }}" class="rounded" style="height:60px"></div>
                        @endif
                        <input type="file" name="photo" accept="image/*" class="form-control">
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="is_active" value="1" class="form-check-input" id="isActive" @checked(old('is_active', $teacher->is_active ?? true))>
                        <label class="form-check-label" for="isActive">{{ __('Active') }}</label>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-brand w-100 py-2"><i class="bi bi-check-lg"></i> {{ __('Save') }}</button>
        </div>
    </div>
</form>
@endsection
