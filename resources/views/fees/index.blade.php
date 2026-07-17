@extends('layouts.app')
@section('title', __('Invoices'))

@section('content')
@php $cur = \App\Models\Setting::get('currency_symbol','৳'); @endphp

<div class="row g-3 mb-3">
    <div class="col-6 col-lg-4">
        <div class="stat-card bg-brand-2">
            <i class="bi bi-receipt stat-icon"></i>
            <div class="stat-value">{{ $cur }}{{ number_format($summary['total']) }}</div>
            <div class="stat-label">{{ __('Total') }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-4">
        <div class="stat-card bg-ok">
            <i class="bi bi-cash-stack stat-icon"></i>
            <div class="stat-value">{{ $cur }}{{ number_format($summary['collected']) }}</div>
            <div class="stat-label">{{ __('Collected') }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-4">
        <div class="stat-card bg-warn">
            <i class="bi bi-exclamation-circle stat-icon"></i>
            <div class="stat-value">{{ $cur }}{{ number_format($summary['due']) }}</div>
            <div class="stat-label">{{ __('Due') }}</div>
        </div>
    </div>
</div>

<div class="page-head">
    <h2><i class="bi bi-receipt"></i> {{ __('Invoices') }} <span class="count-badge">{{ $invoices->total() }}</span></h2>
    <div class="spacer"></div>
    <a href="{{ route('fees.generate.form') }}" class="btn btn-outline-brand btn-sm"><i class="bi bi-lightning-charge"></i> {{ __('Generate Invoices') }}</a>
    <a href="{{ route('fees.create') }}" class="btn btn-brand btn-sm"><i class="bi bi-plus-lg"></i> {{ __('Add New') }}</a>
    <form method="POST" action="{{ route('fees.remind_all') }}" class="d-inline" onsubmit="return confirm('{{ __('Send reminder SMS to all students with dues?') }}')">
        @csrf
        <button type="submit" class="btn btn-outline-brand btn-sm"><i class="bi bi-bell"></i> {{ __('Send Reminder to All') }}</button>
    </form>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('fees.index') }}" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label">{{ __('Search') }}</label>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="{{ __('Invoice no, student name or ID') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">{{ __('Status') }}</label>
                <select name="status" class="form-select">
                    <option value="">{{ __('All') }}</option>
                    <option value="unpaid" @selected(request('status')==='unpaid')>{{ __('Unpaid') }}</option>
                    <option value="partial" @selected(request('status')==='partial')>{{ __('Partial') }}</option>
                    <option value="paid" @selected(request('status')==='paid')>{{ __('Paid') }}</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-outline-brand w-100"><i class="bi bi-funnel"></i> {{ __('Filter') }}</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>{{ __('Invoice No') }}</th>
                    <th>{{ __('Student') }}</th>
                    <th>{{ __('Title') }}</th>
                    <th>{{ __('Net') }}</th>
                    <th>{{ __('Paid') }}</th>
                    <th>{{ __('Due') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th>{{ __('Due Date') }}</th>
                    <th class="text-end">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $inv)
                    <tr>
                        <td>{{ $inv->invoice_no }}</td>
                        <td>
                            <div>{{ $inv->student?->localizedName() }}</div>
                            <div class="small text-muted">{{ $inv->student?->student_id }}</div>
                        </td>
                        <td>{{ $inv->title }}</td>
                        <td>{{ $cur }}{{ number_format($inv->net_amount) }}</td>
                        <td>{{ $cur }}{{ number_format($inv->paid_amount) }}</td>
                        <td>{{ $cur }}{{ number_format($inv->balance()) }}</td>
                        <td>
                            @if($inv->status === 'paid')
                                <span class="badge bg-paid">{{ __('Paid') }}</span>
                            @elseif($inv->status === 'partial')
                                <span class="badge bg-partial">{{ __('Partial') }}</span>
                            @else
                                <span class="badge bg-unpaid">{{ __('Unpaid') }}</span>
                            @endif
                        </td>
                        <td>{{ $inv->due_date ? $inv->due_date->format('d M Y') : '-' }}</td>
                        <td class="text-end">
                            <a href="{{ route('fees.show',$inv) }}" class="btn btn-sm btn-outline-brand" title="{{ __('View') }}"><i class="bi bi-eye"></i></a>
                            @if($inv->status !== 'paid')
                                <a href="{{ route('payments.create',$inv) }}" class="btn btn-sm btn-brand" title="{{ __('Collect') }}"><i class="bi bi-cash"></i></a>
                                <form method="POST" action="{{ route('fees.remind',$inv) }}" class="d-inline" onsubmit="return confirm('{{ __('Send reminder SMS?') }}')">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-brand" title="{{ __('Remind') }}"><i class="bi bi-bell"></i></button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('fees.destroy',$inv) }}" class="d-inline" onsubmit="return confirm('{{ __('Are you sure?') }}')">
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

<div class="mt-3">{{ $invoices->links() }}</div>
@endsection
