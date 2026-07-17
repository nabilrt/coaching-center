@extends('layouts.app')
@section('title', __('Send SMS'))

@section('content')
<div class="page-head">
    <h2><i class="bi bi-chat-dots"></i> {{ __('Send SMS') }}</h2>
    <div class="spacer"></div>
    @if($balance !== null)
        <span class="badge badge-soft">{{ __('SMS Balance') }}: {{ $balance }}</span>
    @endif
</div>

@if(!$configured)
    <div class="alert alert-warning d-flex align-items-center justify-content-between">
        <span><i class="bi bi-exclamation-triangle-fill"></i> {{ __('SMS gateway token is not configured. Set it in Settings.') }}</span>
        <a href="{{ route('settings.edit') }}" class="btn btn-sm btn-outline-brand">{{ __('Settings') }}</a>
    </div>
@endif

<form method="POST" action="{{ route('sms.send') }}">
    @csrf
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">{{ __('Recipients') }}</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">{{ __('Target') }}</label>
                        <div class="d-flex flex-wrap gap-3">
                            <div class="form-check">
                                <input type="radio" name="target" value="class" id="targetClass" class="form-check-input" @checked(old('target','class')==='class')>
                                <label class="form-check-label" for="targetClass">{{ __('Class') }}</label>
                            </div>
                            <div class="form-check">
                                <input type="radio" name="target" value="all" id="targetAll" class="form-check-input" @checked(old('target')==='all')>
                                <label class="form-check-label" for="targetAll">{{ __('All Students') }}</label>
                            </div>
                            <div class="form-check">
                                <input type="radio" name="target" value="custom" id="targetCustom" class="form-check-input" @checked(old('target')==='custom')>
                                <label class="form-check-label" for="targetCustom">{{ __('Custom Numbers') }}</label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3" id="classBlock">
                        <label class="form-label">{{ __('Class') }}</label>
                        <select name="academic_class_id" class="form-select @error('academic_class_id') is-invalid @enderror">
                            <option value="">{{ __('Select Class') }}</option>
                            @foreach($classes as $c)
                                <option value="{{ $c->id }}" @selected(old('academic_class_id')==$c->id)>{{ $c->localizedName() }}</option>
                            @endforeach
                        </select>
                        @error('academic_class_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3" id="customBlock">
                        <label class="form-label">{{ __('Numbers') }}</label>
                        <textarea name="numbers" rows="3" class="form-control @error('numbers') is-invalid @enderror" placeholder="017XXXXXXXX, 018XXXXXXXX">{{ old('numbers') }}</textarea>
                        <div class="form-text">{{ __('Separate multiple numbers with a comma or space.') }}</div>
                        @error('numbers')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">{{ __('Message') }}</div>
                <div class="card-body">
                    <div class="mb-2">
                        <label class="form-label required">{{ __('Message') }}</label>
                        <textarea name="message" id="smsMessage" rows="5" maxlength="1000" class="form-control @error('message') is-invalid @enderror" required>{{ old('message') }}</textarea>
                        @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="small text-muted">
                        <span id="charCount">0</span>/1000 {{ __('characters') }} &middot;
                        <span id="segCount">0</span> {{ __('SMS segment(s)') }}
                    </div>
                    <div class="form-text">{{ __('Bangla (Unicode) text counts as 70 characters per SMS; plain English counts as 160.') }}</div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body d-grid gap-2">
                    <button type="submit" class="btn btn-brand py-2"><i class="bi bi-send"></i> {{ __('Send SMS') }}</button>
                    <a href="{{ route('sms.logs') }}" class="btn btn-outline-brand">{{ __('View Logs') }}</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    (function () {
        const radios = document.querySelectorAll('input[name="target"]');
        const classBlock = document.getElementById('classBlock');
        const customBlock = document.getElementById('customBlock');

        function toggleBlocks() {
            const val = document.querySelector('input[name="target"]:checked')?.value;
            classBlock.style.display = (val === 'class') ? '' : 'none';
            customBlock.style.display = (val === 'custom') ? '' : 'none';
        }
        radios.forEach(r => r.addEventListener('change', toggleBlocks));
        toggleBlocks();

        const msg = document.getElementById('smsMessage');
        const charCount = document.getElementById('charCount');
        const segCount = document.getElementById('segCount');

        function isUnicode(text) {
            // Any character outside the GSM/ASCII range (e.g. Bangla) makes it Unicode
            return /[^\x00-\x7F]/.test(text);
        }
        function updateCounter() {
            const text = msg.value;
            const len = text.length;
            charCount.textContent = len;
            const perSeg = isUnicode(text) ? 70 : 160;
            segCount.textContent = len === 0 ? 0 : Math.ceil(len / perSeg);
        }
        msg.addEventListener('input', updateCounter);
        updateCounter();
    })();
</script>
@endpush
