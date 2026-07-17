@extends('layouts.app')
@section('title', __('Settings'))

@section('content')
<div class="page-head">
    <h2><i class="bi bi-gear"></i> {{ __('Settings') }}</h2>
</div>

<div class="card mb-3">
    <div class="card-header">{{ __('Branding') }}</div>
    <div class="card-body">
        <form method="POST" action="{{ route('settings.branding') }}" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label required">{{ __('Institute Name') }}</label>
                    <input name="institute_name" value="{{ old('institute_name', $settings['institute_name'] ?? '') }}" class="form-control @error('institute_name') is-invalid @enderror" required>
                    @error('institute_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('Institute Name (Bangla)') }}</label>
                    <input name="institute_name_bn" value="{{ old('institute_name_bn', $settings['institute_name_bn'] ?? '') }}" class="form-control">
                </div>
                <div class="col-md-8">
                    <label class="form-label">{{ __('Address') }}</label>
                    <input name="institute_address" value="{{ old('institute_address', $settings['institute_address'] ?? '') }}" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('Phone') }}</label>
                    <input name="institute_phone" value="{{ old('institute_phone', $settings['institute_phone'] ?? '') }}" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('Theme Color') }}</label>
                    <input type="color" name="theme_color" value="{{ old('theme_color', $settings['theme_color'] ?? '#0F3040') }}" class="form-control form-control-color">
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('Currency Symbol') }}</label>
                    <input name="currency_symbol" value="{{ old('currency_symbol', $settings['currency_symbol'] ?? '৳') }}" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('Logo') }}</label>
                    <input type="file" name="logo" accept="image/*" class="form-control">
                </div>
                @if(!empty($settings['institute_logo']))
                <div class="col-12">
                    <img src="{{ asset('storage/'.$settings['institute_logo']) }}" alt="logo" height="60" class="mb-2 d-block">
                    <div class="form-check">
                        <input type="checkbox" name="remove_logo" value="1" class="form-check-input" id="removeLogo">
                        <label class="form-check-label" for="removeLogo">{{ __('Remove current logo') }}</label>
                    </div>
                </div>
                @endif
            </div>
            <div class="mt-3">
                <button type="submit" class="btn btn-brand"><i class="bi bi-check-lg"></i> {{ __('Save') }}</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">{{ __('SMS Settings') }}</div>
    <div class="card-body">
        <form method="POST" action="{{ route('settings.sms') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">{{ __('GreenWeb SMS API Token') }}</label>
                <input name="sms_token" value="{{ old('sms_token', $settings['sms_token'] ?? '') }}" class="form-control">
                <div class="form-text">{{ __('Get your token from sms.greenweb.com.bd') }}</div>
            </div>

            @php
                $templates = [
                    'quiz' => __('Quiz / Marks Template'),
                    'fee' => __('Fee Due Template'),
                    'attendance' => __('Attendance Template'),
                    'payment' => __('Payment Received Template'),
                    'admission' => __('Admission Template'),
                ];
            @endphp

            @foreach($templates as $key => $label)
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <label class="form-label mb-0">{{ $label }}</label>
                        <div class="form-check form-switch">
                            <input type="checkbox" name="sms_enabled_{{ $key }}" value="1" class="form-check-input" id="smsEnabled{{ $key }}" @checked(($settings['sms_enabled_'.$key] ?? '') === '1')>
                            <label class="form-check-label" for="smsEnabled{{ $key }}">{{ __('Enabled') }}</label>
                        </div>
                    </div>
                    <textarea name="sms_template_{{ $key }}" rows="2" class="form-control mt-1">{{ old('sms_template_'.$key, $settings['sms_template_'.$key] ?? '') }}</textarea>
                </div>
            @endforeach

            <div class="alert alert-info">
                <strong>{{ __('Available placeholders') }}:</strong>
                <div class="mt-1">
                    {student} {student_id} {roll} {class} {subject} {exam} {marks} {total} {due} {title} {due_date} {amount} {receipt} {status} {date} {currency} {institute}
                </div>
            </div>

            <button type="submit" class="btn btn-brand"><i class="bi bi-check-lg"></i> {{ __('Save') }}</button>
        </form>
    </div>
</div>
@endsection
