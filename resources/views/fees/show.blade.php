@extends('layouts.app')
@section('title', __('Invoice'))

@section('content')
@php $cur = \App\Models\Setting::get('currency_symbol','৳'); @endphp

<div class="page-head">
    <h2><i class="bi bi-receipt"></i> {{ __('Invoice') }} {{ $invoice->invoice_no }}</h2>
    <div class="spacer"></div>
    @if($invoice->status !== 'paid')
        <a href="{{ route('payments.create',$invoice) }}" class="btn btn-brand btn-sm"><i class="bi bi-cash"></i> {{ __('Collect Payment') }}</a>
        <form method="POST" action="{{ route('fees.remind',$invoice) }}" class="d-inline" onsubmit="return confirm('{{ __('Send reminder SMS?') }}')">
            @csrf
            <button class="btn btn-outline-brand btn-sm"><i class="bi bi-bell"></i> {{ __('Remind') }}</button>
        </form>
    @endif
    <a href="{{ route('fees.index') }}" class="btn btn-outline-brand btn-sm"><i class="bi bi-arrow-left"></i> {{ __('Back') }}</a>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">{{ __('Invoice') }}</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <tbody>
                        <tr><th>{{ __('Invoice No') }}</th><td>{{ $invoice->invoice_no }}</td></tr>
                        <tr><th>{{ __('Title') }}</th><td>{{ $invoice->title }}</td></tr>
                        <tr><th>{{ __('Period') }}</th><td>{{ $invoice->period_month ? date('F', mktime(0,0,0,$invoice->period_month,1)) : '-' }} {{ $invoice->period_year }}</td></tr>
                        <tr><th>{{ __('Amount') }}</th><td>{{ $cur }}{{ number_format($invoice->amount) }}</td></tr>
                        <tr><th>{{ __('Discount') }}</th><td>{{ $cur }}{{ number_format($invoice->discount) }}</td></tr>
                        <tr><th>{{ __('Fine') }}</th><td>{{ $cur }}{{ number_format($invoice->fine) }}</td></tr>
                        <tr><th>{{ __('Net Amount') }}</th><td>{{ $cur }}{{ number_format($invoice->net_amount) }}</td></tr>
                        <tr><th>{{ __('Paid') }}</th><td>{{ $cur }}{{ number_format($invoice->paid_amount) }}</td></tr>
                        <tr><th>{{ __('Due') }}</th><td>{{ $cur }}{{ number_format($invoice->balance()) }}</td></tr>
                        <tr>
                            <th>{{ __('Status') }}</th>
                            <td>
                                @if($invoice->status === 'paid')
                                    <span class="badge bg-paid">{{ __('Paid') }}</span>
                                @elseif($invoice->status === 'partial')
                                    <span class="badge bg-partial">{{ __('Partial') }}</span>
                                @else
                                    <span class="badge bg-unpaid">{{ __('Unpaid') }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr><th>{{ __('Due Date') }}</th><td>{{ $invoice->due_date ? $invoice->due_date->format('d M Y') : '-' }}</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">{{ __('Student') }}</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <tbody>
                        <tr><th>{{ __('Name') }}</th><td>{{ $invoice->student?->localizedName() }}</td></tr>
                        <tr><th>{{ __('Student ID') }}</th><td>{{ $invoice->student?->student_id }}</td></tr>
                        <tr><th>{{ __('Class') }}</th><td>{{ $invoice->student?->academicClass?->localizedName() }}</td></tr>
                        <tr><th>{{ __('Guardian Name') }}</th><td>{{ $invoice->student?->guardian_name }}</td></tr>
                        <tr><th>{{ __('Guardian Phone') }}</th><td>{{ $invoice->student?->guardian_phone }}</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card mt-3">
    <div class="card-header">{{ __('Payments') }}</div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>{{ __('Receipt No') }}</th>
                    <th>{{ __('Amount') }}</th>
                    <th>{{ __('Method') }}</th>
                    <th>{{ __('Paid On') }}</th>
                    <th>{{ __('Received By') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoice->payments as $p)
                    <tr>
                        <td>{{ $p->receipt_no }}</td>
                        <td>{{ $cur }}{{ number_format($p->amount) }}</td>
                        <td><span class="badge badge-soft">{{ strtoupper($p->method) }}</span></td>
                        <td>{{ $p->paid_on ? $p->paid_on->format('d M Y') : '-' }}</td>
                        <td>{{ $p->receiver?->name }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-3">{{ __('No records found') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
