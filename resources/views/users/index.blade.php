@extends('layouts.app')
@section('title', __('Users'))

@section('content')
<div class="page-head">
    <h2><i class="bi bi-person-badge"></i> {{ __('Users') }} <span class="count-badge">{{ $users->total() }}</span></h2>
    <div class="spacer"></div>
    <a href="{{ route('users.create') }}" class="btn btn-brand btn-sm"><i class="bi bi-plus-lg"></i> {{ __('Add New') }}</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>{{ __('Name') }}</th>
                    <th>{{ __('Email') }}</th>
                    <th>{{ __('Role') }}</th>
                    <th>{{ __('Phone') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th class="text-end">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $u)
                    <tr>
                        <td>{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td><span class="badge badge-soft">{{ $u->roleModel?->name ?? __(ucfirst($u->role)) }}</span></td>
                        <td>{{ $u->phone ?? '-' }}</td>
                        <td>
                            @if($u->is_active)
                                <span class="badge bg-paid">{{ __('Active') }}</span>
                            @else
                                <span class="badge bg-unpaid">{{ __('Inactive') }}</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('users.edit',$u) }}" class="btn btn-sm btn-outline-brand" title="{{ __('Edit') }}"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('users.destroy',$u) }}" class="d-inline" onsubmit="return confirm('{{ __('Are you sure?') }}')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="{{ __('Delete') }}"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-3">{{ __('No records found') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $users->links() }}</div>
@endsection
