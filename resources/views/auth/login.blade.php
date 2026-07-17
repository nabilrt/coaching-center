@extends('layouts.guest')
@section('title', __('Login'))

@push('styles')
<style>
    /* ===== Login screen — scoped two-panel layout (.lg- prefix) ===== */
    .lg-shell {
        min-height: 100vh;
        display: grid;
        grid-template-columns: 1.05fr 1fr;
        background: #fff;
    }

    /* ---------- LEFT: branded hero ---------- */
    .lg-hero {
        position: relative;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 52px 54px;
        color: #eaf1f4;
        background:
            radial-gradient(1100px 600px at -10% -10%, rgba(33,182,168,.28), transparent 55%),
            radial-gradient(900px 700px at 115% 120%, rgba(33,182,168,.16), transparent 50%),
            linear-gradient(160deg, var(--brand) 0%, var(--brand-600) 55%, var(--brand-700) 100%);
    }
    /* decorative rings / grid motif */
    .lg-hero::before {
        content: "";
        position: absolute;
        top: -140px; right: -120px;
        width: 380px; height: 380px;
        border-radius: 50%;
        border: 26px solid rgba(255,255,255,.05);
    }
    .lg-hero::after {
        content: "";
        position: absolute;
        bottom: -90px; left: -70px;
        width: 260px; height: 260px;
        border-radius: 50%;
        background: rgba(33,182,168,.12);
        filter: blur(6px);
    }
    .lg-hero > * { position: relative; z-index: 1; }

    .lg-brand { display: flex; align-items: center; gap: 14px; }
    .lg-brand .lg-logo-wrap {
        width: 58px; height: 58px; flex: none;
        display: grid; place-items: center;
        background: rgba(255,255,255,.12);
        border: 1px solid rgba(255,255,255,.18);
        border-radius: 16px;
        backdrop-filter: blur(4px);
    }
    .lg-brand .lg-logo-wrap img { max-width: 40px; max-height: 40px; object-fit: contain; }
    .lg-brand .lg-logo-wrap i { font-size: 30px; color: var(--accent); }
    .lg-brand .lg-name { font-size: 19px; font-weight: 700; color: #fff; line-height: 1.15; letter-spacing: .2px; }
    .lg-brand .lg-kicker { font-size: 11.5px; text-transform: uppercase; letter-spacing: .16em; color: var(--accent); font-weight: 600; }

    .lg-hero-mid { max-width: 460px; }
    .lg-headline {
        font-size: 33px; font-weight: 750; color: #fff; line-height: 1.18;
        margin: 0 0 14px; letter-spacing: -.3px;
    }
    .lg-headline .lg-accent { color: var(--accent); }
    .lg-tagline { font-size: 15px; color: #c3d2d9; line-height: 1.6; margin: 0 0 30px; }

    .lg-features { list-style: none; padding: 0; margin: 0; display: grid; gap: 15px; }
    .lg-features li { display: flex; align-items: center; gap: 14px; font-size: 14.5px; color: #dbe6ea; }
    .lg-features .lg-fi {
        width: 40px; height: 40px; flex: none;
        display: grid; place-items: center;
        border-radius: 11px;
        background: rgba(33,182,168,.16);
        border: 1px solid rgba(33,182,168,.3);
        color: var(--accent); font-size: 18px;
    }
    .lg-features li strong { font-weight: 600; color: #fff; }

    .lg-hero-foot { font-size: 12.5px; color: #8aa2ac; }

    /* ---------- RIGHT: form ---------- */
    .lg-panel {
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 48px 60px;
    }
    .lg-panel-inner { width: 100%; max-width: 380px; margin: 0 auto; }

    .lg-lang { display: flex; justify-content: flex-end; gap: 6px; margin-bottom: 34px; }
    .lg-lang a {
        font-size: 12.5px; font-weight: 600; padding: 5px 12px; border-radius: 20px;
        color: var(--muted); border: 1px solid var(--line); background: #fff; transition: all .14s;
    }
    .lg-lang a:hover { color: var(--brand); border-color: var(--brand-soft); background: var(--brand-tint); }
    .lg-lang a.lg-lang-active { color: #fff; background: var(--brand); border-color: var(--brand); }

    .lg-welcome { font-size: 26px; font-weight: 750; color: var(--brand); margin: 0 0 6px; letter-spacing: -.3px; }
    .lg-sub { font-size: 14px; color: var(--muted); margin: 0 0 28px; }

    /* mobile-only compact brand shown above the form */
    .lg-mobile-brand { display: none; align-items: center; gap: 12px; margin-bottom: 26px; }
    .lg-mobile-brand .lg-mb-logo {
        width: 46px; height: 46px; flex: none; display: grid; place-items: center;
        background: var(--brand); border-radius: 13px;
    }
    .lg-mobile-brand .lg-mb-logo img { max-width: 32px; max-height: 32px; object-fit: contain; }
    .lg-mobile-brand .lg-mb-logo i { color: var(--accent); font-size: 24px; }
    .lg-mobile-brand .lg-mb-name { font-size: 16px; font-weight: 700; color: var(--brand); line-height: 1.2; }

    .lg-field { margin-bottom: 18px; }
    .lg-field .form-label { font-weight: 600; font-size: 13px; color: #29393f; margin-bottom: 6px; }
    .lg-input-wrap { position: relative; }
    .lg-input-wrap .lg-ficon {
        position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
        color: #98a8b0; font-size: 16px; pointer-events: none;
    }
    .lg-input-wrap .form-control {
        height: 48px; padding-left: 42px; border-radius: 11px; border-color: #d7dfe3;
        font-size: 14.5px; background: var(--brand-tint);
    }
    .lg-input-wrap .form-control:focus {
        background: #fff; border-color: var(--accent);
        box-shadow: 0 0 0 .22rem rgba(33,182,168,.16);
    }
    .lg-input-wrap .form-control:focus + .lg-ficon,
    .lg-input-wrap:focus-within .lg-ficon { color: var(--accent); }
    .lg-toggle-pass {
        position: absolute; right: 8px; top: 50%; transform: translateY(-50%);
        border: 0; background: transparent; color: #98a8b0; padding: 8px; cursor: pointer; font-size: 16px;
    }
    .lg-toggle-pass:hover { color: var(--brand); }

    .lg-row { display: flex; align-items: center; justify-content: space-between; margin-bottom: 22px; }
    .lg-row .form-check-label { font-size: 13.5px; color: #3a4a51; }
    .lg-row .form-check-input:checked { background-color: var(--accent); border-color: var(--accent); }

    .lg-btn {
        width: 100%; height: 50px; border: 0; border-radius: 11px; cursor: pointer;
        font-size: 15px; font-weight: 650; color: #fff; letter-spacing: .2px;
        display: inline-flex; align-items: center; justify-content: center; gap: 9px;
        background: linear-gradient(120deg, var(--brand) 0%, #17566a 100%);
        box-shadow: 0 12px 26px -12px rgba(15,48,64,.6);
        transition: transform .12s ease, box-shadow .18s ease, filter .18s ease;
    }
    .lg-btn:hover { filter: brightness(1.06); box-shadow: 0 16px 30px -12px rgba(15,48,64,.7); }
    .lg-btn:active { transform: translateY(1px); }
    .lg-btn i { color: var(--accent); }

    .lg-demo {
        margin-top: 24px; padding: 12px 14px; border-radius: 11px; font-size: 12.5px;
        color: #3a4a51; background: var(--brand-tint); border: 1px dashed var(--brand-soft);
        display: flex; align-items: center; gap: 9px;
    }
    .lg-demo i { color: var(--accent); font-size: 15px; }
    .lg-demo code { color: var(--brand); font-weight: 600; }

    .lg-invalid { font-size: 12.5px; color: var(--danger); margin-top: 6px; display: block; }
    .lg-panel .alert { border-radius: 11px; }

    /* ---------- Responsive ---------- */
    @media (max-width: 991.98px) {
        .lg-hero { padding: 40px 40px; }
        .lg-panel { padding: 40px; }
        .lg-headline { font-size: 28px; }
    }
    @media (max-width: 767.98px) {
        .lg-shell { grid-template-columns: 1fr; }
        .lg-hero { display: none; }
        .lg-panel { padding: 30px 22px; min-height: 100vh; justify-content: flex-start; padding-top: 40px; }
        .lg-mobile-brand { display: flex; }
        .lg-welcome { font-size: 23px; }
    }
</style>
@endpush

@section('content')
@php
    $instName = app()->getLocale()==='bn' ? ($branding['name_bn'] ?? $branding['name']) : $branding['name'];
    $locale = app()->getLocale();
@endphp
<div class="lg-shell">

    {{-- ============ LEFT : branded hero ============ --}}
    <aside class="lg-hero">
        <div class="lg-brand">
            <div class="lg-logo-wrap">
                @if(!empty($branding['logo']))
                    <img src="{{ asset('storage/'.$branding['logo']) }}" alt="{{ $instName }}">
                @else
                    <i class="bi bi-mortarboard-fill"></i>
                @endif
            </div>
            <div>
                <div class="lg-kicker">{{ __('Admin Portal') }}</div>
                <div class="lg-name">{{ $instName }}</div>
            </div>
        </div>

        <div class="lg-hero-mid">
            <h1 class="lg-headline">{{ __('Run your coaching center') }}<br><span class="lg-accent">{{ __('all in one place.') }}</span></h1>
            <p class="lg-tagline">{{ __('Students, fees, exams and parent communication — managed from a single, bilingual dashboard.') }}</p>

            <ul class="lg-features">
                <li>
                    <span class="lg-fi"><i class="bi bi-people-fill"></i></span>
                    <span><strong>{{ __('Student & Fee Management') }}</strong></span>
                </li>
                <li>
                    <span class="lg-fi"><i class="bi bi-chat-dots-fill"></i></span>
                    <span><strong>{{ __('SMS Alerts to Parents') }}</strong></span>
                </li>
                <li>
                    <span class="lg-fi"><i class="bi bi-journal-check"></i></span>
                    <span><strong>{{ __('Exams & Report Cards') }}</strong></span>
                </li>
                <li>
                    <span class="lg-fi"><i class="bi bi-translate"></i></span>
                    <span><strong>{{ __('Bilingual বাংলা / English') }}</strong></span>
                </li>
            </ul>
        </div>

        <div class="lg-hero-foot">
            &copy; {{ date('Y') }} {{ $instName }}. {{ __('All rights reserved.') }}
        </div>
    </aside>

    {{-- ============ RIGHT : login form ============ --}}
    <main class="lg-panel">
        <div class="lg-panel-inner">

            <div class="lg-lang">
                <a href="{{ route('locale.switch','en') }}" class="{{ $locale==='en' ? 'lg-lang-active' : '' }}">English</a>
                <a href="{{ route('locale.switch','bn') }}" class="{{ $locale==='bn' ? 'lg-lang-active' : '' }}">বাংলা</a>
            </div>

            <div class="lg-mobile-brand">
                <div class="lg-mb-logo">
                    @if(!empty($branding['logo']))
                        <img src="{{ asset('storage/'.$branding['logo']) }}" alt="{{ $instName }}">
                    @else
                        <i class="bi bi-mortarboard-fill"></i>
                    @endif
                </div>
                <div class="lg-mb-name">{{ $instName }}</div>
            </div>

            <h2 class="lg-welcome">{{ __('Welcome back') }}</h2>
            <p class="lg-sub">{{ __('Sign in to continue') }}</p>

            @include('partials.flash')

            <form method="POST" action="{{ route('login') }}" novalidate>
                @csrf

                <div class="lg-field">
                    <label class="form-label" for="lg-email">{{ __('Email') }}</label>
                    <div class="lg-input-wrap">
                        <input type="email" name="email" id="lg-email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="admin@coaching.test" required autofocus>
                        <i class="bi bi-envelope lg-ficon"></i>
                    </div>
                    @error('email')<span class="lg-invalid"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</span>@enderror
                </div>

                <div class="lg-field">
                    <label class="form-label" for="lg-password">{{ __('Password') }}</label>
                    <div class="lg-input-wrap">
                        <input type="password" name="password" id="lg-password"
                               class="form-control" placeholder="••••••••" required>
                        <i class="bi bi-lock lg-ficon"></i>
                        <button type="button" class="lg-toggle-pass" data-target="lg-password"
                                aria-label="{{ __('Show password') }}">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="lg-row">
                    <div class="form-check">
                        <input type="checkbox" name="remember" class="form-check-input" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember">{{ __('Remember me') }}</label>
                    </div>
                </div>

                <button type="submit" class="lg-btn">
                    <i class="bi bi-box-arrow-in-right"></i> {{ __('Login') }}
                </button>
            </form>

            <div class="lg-demo">
                <i class="bi bi-info-circle-fill"></i>
                <span>{{ __('Demo') }}: <code>admin@coaching.test</code> / <code>password</code></span>
            </div>

        </div>
    </main>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.lg-toggle-pass').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(btn.dataset.target);
            var icon = btn.querySelector('i');
            if (!input) return;
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        });
    });
</script>
@endpush
