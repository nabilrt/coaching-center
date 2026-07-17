@extends('layouts.app')
@section('title', __('Collect Payment'))

@section('content')
@php $cur = \App\Models\Setting::get('currency_symbol','৳'); @endphp
<div class="page-head">
    <h2><i class="bi bi-cash-coin"></i> {{ __('Collect Payment') }}</h2>
    <div class="spacer"></div>
    <a href="{{ route('fees.show',$invoice) }}" class="btn btn-outline-brand btn-sm"><i class="bi bi-arrow-left"></i> {{ __('Back') }}</a>
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">{{ __('Invoice') }}</div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item d-flex justify-content-between"><span class="text-muted">{{ __('Invoice No') }}</span><span>{{ $invoice->invoice_no }}</span></li>
                <li class="list-group-item d-flex justify-content-between"><span class="text-muted">{{ __('Student') }}</span><span>{{ $invoice->student->localizedName() }}</span></li>
                <li class="list-group-item d-flex justify-content-between"><span class="text-muted">{{ __('Student ID') }}</span><span>{{ $invoice->student->student_id }}</span></li>
                <li class="list-group-item d-flex justify-content-between"><span class="text-muted">{{ __('Title') }}</span><span>{{ $invoice->title }}</span></li>
                <li class="list-group-item d-flex justify-content-between"><span class="text-muted">{{ __('Net Amount') }}</span><span>{{ $cur }}{{ number_format($invoice->net_amount) }}</span></li>
                <li class="list-group-item d-flex justify-content-between"><span class="text-muted">{{ __('Paid Amount') }}</span><span>{{ $cur }}{{ number_format($invoice->paid_amount) }}</span></li>
                <li class="list-group-item d-flex justify-content-between bg-light"><span class="fw-semibold">{{ __('Balance') }}</span><span class="fw-semibold text-danger">{{ $cur }}{{ number_format($invoice->balance()) }}</span></li>
            </ul>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">{{ __('Payment') }}</div>
            <div class="card-body">
                <form method="POST" action="{{ route('payments.store',$invoice) }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label required">{{ __('Amount') }}</label>
                            <div class="input-group">
                                <span class="input-group-text">{{ $cur }}</span>
                                <input type="number" step="0.01" min="1" max="{{ $invoice->balance() }}" name="amount" value="{{ old('amount', $invoice->balance()) }}" class="form-control @error('amount') is-invalid @enderror" required>
                            </div>
                            @error('amount')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">{{ __('Payment Method') }}</label>
                            <select name="method" class="form-select" required>
                                @foreach(['cash'=>'Cash','bkash'=>'bKash','nagad'=>'Nagad','rocket'=>'Rocket','card'=>'Card','bank'=>'Bank'] as $k=>$v)
                                    <option value="{{ $k }}" @selected(old('method','cash')==$k)>{{ __($v) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('Transaction Ref') }}</label>
                            <input name="txn_ref" value="{{ old('txn_ref') }}" class="form-control" placeholder="{{ __('Optional') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">{{ __('Date') }}</label>
                            <input type="date" name="paid_on" value="{{ old('paid_on', now()->toDateString()) }}" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">{{ __('Note') }}</label>
                            <input name="note" value="{{ old('note') }}" class="form-control">
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input type="checkbox" name="send_sms" value="1" class="form-check-input" id="sendSms" checked>
                                <label class="form-check-label" for="sendSms">{{ __('Send payment confirmation SMS to guardian') }}</label>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-brand mt-3 py-2"><i class="bi bi-check-lg"></i> {{ __('Receive Payment') }}</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
