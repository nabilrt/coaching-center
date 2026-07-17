@extends('layouts.app')
@section('title', __('Batches'))

@section('content')
<div class="page-head">
    <h2><i class="bi bi-collection"></i> {{ __('Batches') }} <span class="count-badge">{{ $batches->total() }}</span></h2>
    <div class="spacer"></div>
    <a href="{{ route('batches.create') }}" class="btn btn-brand btn-sm"><i class="bi bi-plus-lg"></i> {{ __('Add New') }}</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>{{ __('Name') }}</th>
                    <th>{{ __('Class') }}</th>
                    <th>{{ __('Teacher') }}</th>
                    <th>{{ __('Time Slot') }}</th>
                    <th>{{ __('Days') }}</th>
                    <th>{{ __('Room') }}</th>
                    <th>{{ __('Capacity') }}</th>
                    <th>{{ __('Students') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th class="text-end">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($batches as $b)
                    <tr>
                        <td>{{ $b->localizedName() }}</td>
                        <td>{{ $b->academicClass?->localizedName() }}</td>
                        <td>{{ $b->teacher?->name ?? '-' }}</td>
                        <td>{{ $b->time_slot ?? '-' }}</td>
                        <td>{{ $b->days ?? '-' }}</td>
                        <td>{{ $b->room ?? '-' }}</td>
                        <td>{{ $b->capacity ?? '-' }}</td>
                        <td>{{ $b->students_count }}</td>
                        <td>
                            @if($b->is_active)
                                <span class="badge bg-paid">{{ __('Active') }}</span>
                            @else
                                <span class="badge bg-unpaid">{{ __('Inactive') }}</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('batches.edit',$b) }}" class="btn btn-sm btn-outline-brand" title="{{ __('Edit') }}"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('batches.destroy',$b) }}" class="d-inline" onsubmit="return confirm('{{ __('Are you sure?') }}')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="{{ __('Delete') }}"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="10" class="text-center text-muted py-3">{{ __('No records found') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $batches->links() }}</div>
@endsection
