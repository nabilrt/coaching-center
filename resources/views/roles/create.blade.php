@extends('layouts.app')
@section('title', $role->exists ? __('Edit Role') : __('Add Role'))

@section('content')
@php $selected = $role->permissions ?? []; $fullAccess = in_array('*', $selected); @endphp
<div class="page-head">
    <h2><i class="bi bi-shield-lock"></i> {{ $role->exists ? __('Edit Role') : __('Add Role') }}</h2>
    <div class="spacer"></div>
    <a href="{{ route('roles.index') }}" class="btn btn-outline-brand btn-sm"><i class="bi bi-arrow-left"></i> {{ __('Back') }}</a>
</div>

<form method="POST" action="{{ $role->exists ? route('roles.update',$role) : route('roles.store') }}">
    @csrf
    @if($role->exists) @method('PUT') @endif

    <div class="card mb-3">
        <div class="card-header">{{ __('Role Details') }}</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-5">
                    <label class="form-label required">{{ __('Role Name') }}</label>
                    <input name="name" value="{{ old('name', $role->name) }}" class="form-control @error('name') is-invalid @enderror" required {{ $role->slug==='admin' ? 'readonly' : '' }}>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-7">
                    <label class="form-label">{{ __('Description') }}</label>
                    <input name="description" value="{{ old('description', $role->description) }}" class="form-control">
                </div>
            </div>
        </div>
    </div>

    @if($fullAccess && $role->slug==='admin')
        <div class="alert alert-info"><i class="bi bi-info-circle"></i> {{ __('The Administrator role always has full access to every module.') }}</div>
    @else
    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>{{ __('Permissions') }}</span>
            <div class="form-check form-switch mb-0">
                <input type="checkbox" class="form-check-input" id="toggleAll">
                <label class="form-check-label small" for="toggleAll">{{ __('Select all') }}</label>
            </div>
        </div>
        <div class="card-body">
            <div class="row g-3">
                @foreach($catalog as $group => $permissions)
                    <div class="col-md-6">
                        <div class="border rounded p-3 h-100">
                            <div class="fw-semibold text-brand mb-2"><i class="bi bi-folder2-open"></i> {{ __($group) }}</div>
                            @foreach($permissions as $key => $label)
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input perm-check" name="permissions[]" value="{{ $key }}"
                                        id="p_{{ $key }}" @checked(in_array($key, old('permissions', $selected)))>
                                    <label class="form-check-label" for="p_{{ $key }}">{{ __($label) }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <button type="submit" class="btn btn-brand py-2 px-4"><i class="bi bi-check-lg"></i> {{ __('Save') }}</button>
</form>
@endsection

@push('scripts')
<script>
    const toggle = document.getElementById('toggleAll');
    if (toggle) {
        const checks = document.querySelectorAll('.perm-check');
        const sync = () => toggle.checked = [...checks].every(c => c.checked);
        toggle.addEventListener('change', () => checks.forEach(c => c.checked = toggle.checked));
        checks.forEach(c => c.addEventListener('change', sync));
        sync();
    }
</script>
@endpush
