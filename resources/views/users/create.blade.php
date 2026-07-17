@extends('layouts.app')
@section('title', $user->exists ? __('Edit User') : __('Add User'))

@section('content')
<div class="page-head">
    <h2><i class="bi bi-person-badge"></i> {{ $user->exists ? __('Edit User') : __('Add User') }}</h2>
    <div class="spacer"></div>
    <a href="{{ route('users.index') }}" class="btn btn-outline-brand btn-sm"><i class="bi bi-arrow-left"></i> {{ __('Back') }}</a>
</div>

<form method="POST" action="{{ $user->exists ? route('users.update',$user) : route('users.store') }}">
    @csrf
    @if($user->exists) @method('PUT') @endif
    <div class="card">
        <div class="card-header">{{ __('User Information') }}</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label required">{{ __('Name') }}</label>
                    <input name="name" value="{{ old('name', $user->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label required">{{ __('Email') }}</label>
                    <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" class="form-control @error('email') is-invalid @enderror" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label required">{{ __('Role') }}</label>
                    <select name="role_id" class="form-select @error('role_id') is-invalid @enderror" required>
                        <option value="">{{ __('Select Role') }}</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}" @selected(old('role_id', $user->role_id ?? '')==$role->id)>{{ $role->name }}</option>
                        @endforeach
                    </select>
                    @error('role_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('Phone') }}</label>
                    <input name="phone" value="{{ old('phone', $user->phone ?? '') }}" class="form-control @error('phone') is-invalid @enderror">
                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label {{ $user->exists ? '' : 'required' }}">{{ __('Password') }}</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" @if(!$user->exists) required @endif>
                    @if($user->exists)<div class="form-text">{{ __('Leave blank to keep current') }}</div>@endif
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <div class="form-check">
                        <input type="checkbox" name="is_active" value="1" class="form-check-input" id="isActive" @checked(old('is_active', $user->is_active ?? true))>
                        <label class="form-check-label" for="isActive">{{ __('Active') }}</label>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="mt-3">
        <button type="submit" class="btn btn-brand"><i class="bi bi-check-lg"></i> {{ __('Save') }}</button>
        <a href="{{ route('users.index') }}" class="btn btn-outline-brand">{{ __('Back') }}</a>
    </div>
</form>
@endsection
