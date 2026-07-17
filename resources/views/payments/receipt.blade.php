@extends('layouts.app')
@section('title', __('Receipt'))

@section('content')
@php $cur = \App\Models\Setting::get('currency_symbol','৳'); @endphp
<div class="page-head no-print">
    <h2><i class="bi bi-receipt"></i> {{ __('Receipt') }}</h2>
    <div class="spacer"></div>
    <button onclick="window.print()" class="btn btn-brand btn-sm"><i class="bi bi-printer"></i> {{ __('Print') }}</button>
    <a href="{{ route('payments.index') }}" class="btn btn-outline-brand btn-sm"><i class="bi bi-arrow-left"></i> {{ __('Back') }}</a>
</div>

<div class="card mx-auto" style="max-width:640px">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-3">
            <div class="d-flex gap-2 align-items-center">
                @if($branding['logo'])
                    <img src="{{ asset('storage/'.$branding['logo']) }}" style="height:48px">
                @else
                    <i class="bi bi-mortarboard-fill text-brand" style="font-size:40px"></i>
                @endif
                <div>
                    <div class="fw-bold text-brand" style="font-size:18px">{{ app()->getLocale()==='bn' ? $branding['name_bn'] : $branding['name'] }}</div>
                    <div class="small text-muted">{{ $branding['address'] }}</div>
                    <div class="small text-muted">{{ $branding['phone'] }}</div>
                </div>
            </div>
            <div class="text-end">
                <div class="fw-bold text-brand">{{ __('MONEY RECEIPT') }}</div>
                <div class="small">{{ $payment->receipt_no }}</div>
                <div class="small text-muted">{{ $payment->paid_on->format('d M Y') }}</div>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-6">
                <div class="small text-muted">{{ __('Received From') }}</div>
                <div class="fw-semibold">{{ $payment->student->localizedName() }}</div>
                <div class="small">{{ __('Student ID') }}: {{ $payment->student->student_id }}</div>
                <div class="small">{{ __('Class') }}: {{ $payment->student->academicClass?->localizedName() }}</div>
            </div>
            <div class="col-6 text-end">
                <div class="small text-muted">{{ __('Payment Method') }}</div>
                <div class="fw-semibold text-uppercase">{{ $payment->method }}</div>
                @if($payment->txn_ref)<div class="small">{{ __('Ref') }}: {{ $payment->txn_ref }}</div>@endif
            </div>
        </div>

        <table class="table">
            <thead><tr><th>{{ __('Description') }}</th><th class="text-end">{{ __('Amount') }}</th></tr></thead>
            <tbody>
                <tr>
                    <td>{{ $payment->invoice->title }}<div class="small text-muted">{{ $payment->invoice->invoice_no }}</div></td>
                    <td class="text-end">{{ $cur }}{{ number_format($payment->amount, 2) }}</td>
                </tr>
            </tbody>
            <tfoot>
                <tr><th class="text-end">{{ __('Paid') }}</th><th class="text-end">{{ $cur }}{{ number_format($payment->amount, 2) }}</th></tr>
                <tr><td class="text-end text-muted">{{ __('Invoice Balance') }}</td><td class="text-end">{{ $cur }}{{ number_format($payment->invoice->balance(), 2) }}</td></tr>
            </tfoot>
        </table>

        <div class="d-flex justify-content-between mt-5 pt-3">
            <div class="small text-muted">{{ __('Received By') }}: {{ $payment->receiver?->name ?? '-' }}</div>
            <div class="text-center small text-muted">
                <div style="border-top:1px solid #9aa7ae;width:140px"></div>
                {{ __('Authorized Signature') }}
            </div>
        </div>
    </div>
</div>
@endsection
