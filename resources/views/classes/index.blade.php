@extends('layouts.app')
@section('title', __('Classes'))

@section('content')
@php $cur = \App\Models\Setting::get('currency_symbol','৳'); @endphp

<div class="page-head">
    <h2><i class="bi bi-diagram-3"></i> {{ __('Classes') }} <span class="count-badge">{{ $classes->total() }}</span></h2>
    <div class="spacer"></div>
    <a href="{{ route('classes.create') }}" class="btn btn-brand btn-sm"><i class="bi bi-plus-lg"></i> {{ __('Add New') }}</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ __('Name') }}</th>
                    <th>{{ __('Students') }}</th>
                    <th>{{ __('Subjects') }}</th>
                    <th>{{ __('Batches') }}</th>
                    <th>{{ __('Monthly Fee') }}</th>
                    <th>{{ __('Admission Fee') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th class="text-end">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($classes as $c)
                    <tr>
                        <td>{{ $c->numeric_order }}</td>
                        <td>
                            <div>{{ $c->name }}</div>
                            @if($c->name_bn)<div class="small text-muted">{{ $c->name_bn }}</div>@endif
                        </td>
                        <td>{{ $c->students_count }}</td>
                        <td>{{ $c->subjects_count }}</td>
                        <td>{{ $c->batches_count }}</td>
                        <td>{{ $cur }}{{ number_format($c->monthly_fee) }}</td>
                        <td>{{ $cur }}{{ number_format($c->admission_fee) }}</td>
                        <td>
                            @if($c->is_active)
                                <span class="badge bg-paid">{{ __('Active') }}</span>
                            @else
                                <span class="badge bg-unpaid">{{ __('Inactive') }}</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('classes.edit',$c) }}" class="btn btn-sm btn-outline-brand" title="{{ __('Edit') }}"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('classes.destroy',$c) }}" class="d-inline" onsubmit="return confirm('{{ __('Are you sure?') }}')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="{{ __('Delete') }}"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center text-muted py-3">{{ __('No records found') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $classes->links() }}</div>
@endsection
