@extends('layouts.app')
@section('title', __('Payments'))

@section('content')
@php $cur = \App\Models\Setting::get('currency_symbol','৳'); @endphp

<div class="page-head">
    <h2><i class="bi bi-cash-coin"></i> {{ __('Payments') }} <span class="count-badge">{{ $payments->total() }}</span></h2>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('payments.index') }}" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label">{{ __('Search') }}</label>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="{{ __('Receipt no or student') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">{{ __('From') }}</label>
                <input type="date" name="from" value="{{ request('from') }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label">{{ __('To') }}</label>
                <input type="date" name="to" value="{{ request('to') }}" class="form-control">
            </div>
            <div class="col-md-1">
                <button type="submit" class="btn btn-outline-brand w-100"><i class="bi bi-funnel"></i></button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>{{ __('Receipt No') }}</th>
                    <th>{{ __('Date') }}</th>
                    <th>{{ __('Student') }}</th>
                    <th>{{ __('Amount') }}</th>
                    <th>{{ __('Method') }}</th>
                    <th>{{ __('Received By') }}</th>
                    <th class="text-end">{{ __('Action') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $p)
                    <tr>
                        <td>{{ $p->receipt_no }}</td>
                        <td>{{ $p->paid_on ? $p->paid_on->format('d M Y') : '-' }}</td>
                        <td>{{ $p->student?->localizedName() }}</td>
                        <td>{{ $cur }}{{ number_format($p->amount) }}</td>
                        <td><span class="badge badge-soft">{{ strtoupper($p->method) }}</span></td>
                        <td>{{ $p->receiver?->name }}</td>
                        <td class="text-end">
                            <a href="{{ route('payments.receipt',$p) }}" class="btn btn-sm btn-outline-brand" title="{{ __('Receipt') }}"><i class="bi bi-eye"></i></a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-3">{{ __('No records found') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $payments->links() }}</div>
@endsection
