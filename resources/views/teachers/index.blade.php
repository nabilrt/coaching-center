@extends('layouts.app')
@section('title', __('Teachers'))

@section('content')
<div class="page-head">
    <h2><i class="bi bi-person-workspace"></i> {{ __('Teachers') }} <span class="count-badge">{{ $teachers->total() }}</span></h2>
    <div class="spacer"></div>
    <a href="{{ route('teachers.create') }}" class="btn btn-brand btn-sm"><i class="bi bi-plus-lg"></i> {{ __('Add Teacher') }}</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th>{{ __('Teacher') }}</th>
                    <th>{{ __('Designation') }}</th>
                    <th>{{ __('Qualification') }}</th>
                    <th>{{ __('Phone') }}</th>
                    <th class="text-center">{{ __('Subjects') }}</th>
                    <th class="text-center">{{ __('Batches') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            @forelse($teachers as $t)
                <tr>
                    <td class="d-flex align-items-center gap-2">
                        @if($t->photo)
                            <img src="{{ asset('storage/'.$t->photo) }}" class="rounded-circle" style="width:34px;height:34px;object-fit:cover">
                        @else
                            <i class="bi bi-person-circle text-brand" style="font-size:30px"></i>
                        @endif
                        <div>
                            <div class="fw-semibold">{{ $t->name }}</div>
                            <div class="small text-muted">{{ $t->email }}</div>
                        </div>
                    </td>
                    <td>{{ $t->designation ?? '-' }}</td>
                    <td class="text-muted">{{ $t->qualification ?? '-' }}</td>
                    <td>{{ $t->phone ?? '-' }}</td>
                    <td class="text-center">{{ $t->subjects_count }}</td>
                    <td class="text-center">{{ $t->batches_count }}</td>
                    <td><span class="badge {{ $t->is_active ? 'bg-paid' : 'bg-secondary' }}">{{ $t->is_active ? __('Active') : __('Inactive') }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('teachers.edit',$t) }}" class="btn btn-sm btn-outline-brand" title="{{ __('Edit') }}"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('teachers.destroy',$t) }}" class="d-inline" onsubmit="return confirm('{{ __('Are you sure?') }}')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" title="{{ __('Delete') }}"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-muted py-3">{{ __('No records found') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $teachers->links() }}</div>
@endsection
