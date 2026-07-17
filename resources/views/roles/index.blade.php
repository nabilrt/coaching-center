@extends('layouts.app')
@section('title', __('Roles & Permissions'))

@section('content')
<div class="page-head">
    <h2><i class="bi bi-shield-lock"></i> {{ __('Roles & Permissions') }} <span class="count-badge">{{ $roles->count() }}</span></h2>
    <div class="spacer"></div>
    <a href="{{ route('roles.create') }}" class="btn btn-brand btn-sm"><i class="bi bi-plus-lg"></i> {{ __('Add Role') }}</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th>{{ __('Role') }}</th>
                    <th>{{ __('Description') }}</th>
                    <th>{{ __('Permissions') }}</th>
                    <th class="text-center">{{ __('Users') }}</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            @forelse($roles as $role)
                <tr>
                    <td>
                        <span class="fw-semibold text-brand">{{ $role->name }}</span>
                        @if($role->is_system)<span class="badge badge-soft ms-1">{{ __('System') }}</span>@endif
                        <div class="small text-muted">{{ $role->slug }}</div>
                    </td>
                    <td class="text-muted">{{ $role->description }}</td>
                    <td>
                        @if(in_array('*', $role->permissions ?? []))
                            <span class="badge bg-brand">{{ __('Full access') }}</span>
                        @else
                            <span class="badge badge-soft">{{ count($role->permissions ?? []) }} {{ __('permissions') }}</span>
                        @endif
                    </td>
                    <td class="text-center">{{ $role->users_count }}</td>
                    <td class="text-end">
                        <a href="{{ route('roles.edit',$role) }}" class="btn btn-sm btn-outline-brand" title="{{ __('Edit') }}"><i class="bi bi-pencil"></i></a>
                        @unless($role->is_system)
                            <form method="POST" action="{{ route('roles.destroy',$role) }}" class="d-inline" onsubmit="return confirm('{{ __('Are you sure?') }}')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="{{ __('Delete') }}"><i class="bi bi-trash"></i></button>
                            </form>
                        @endunless
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-3">{{ __('No records found') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
