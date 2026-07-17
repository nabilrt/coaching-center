<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Check Result') }} — {{ $branding['name'] }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @include('layouts.theme')
    <style>
        body {
            min-height: 100vh; padding: 40px 16px 32px;
            background:
                radial-gradient(900px 500px at 50% -8%, rgba(33,182,168,.22), transparent 60%),
                linear-gradient(160deg, var(--brand) 0%, var(--brand-700) 100%);
        }
        .rp { max-width: 760px; margin: 0 auto; }

        /* Header */
        .rp-head { text-align: center; color: #fff; margin-bottom: 26px; }
        .rp-logo {
            width: 74px; height: 74px; margin: 0 auto 14px; display: grid; place-items: center;
            background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.18);
            border-radius: 20px; backdrop-filter: blur(4px);
        }
        .rp-logo img { max-width: 52px; max-height: 52px; object-fit: contain; }
        .rp-logo i { font-size: 38px; color: var(--accent); }
        .rp-head h1 { font-size: 23px; font-weight: 750; margin: 0; letter-spacing: .2px; }
        .rp-head p { opacity: .8; margin: 4px 0 0; font-size: 14px; }

        /* Cards */
        .rp-card { background: #fff; border-radius: 16px; box-shadow: 0 18px 40px -20px rgba(0,0,0,.5); margin-bottom: 18px; overflow: hidden; }
        .rp-card-pad { padding: 22px 24px; }

        /* Search */
        .rp-search label { font-weight: 650; font-size: 13px; color: #29393f; margin-bottom: 6px; }
        .rp-search .rp-input-wrap { position: relative; }
        .rp-search .rp-input-wrap i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #98a8b0; }
        .rp-search .form-control { height: 50px; padding-left: 42px; border-radius: 12px; background: var(--brand-tint); border-color: #d7dfe3; font-size: 15px; }
        .rp-search .form-control:focus { background: #fff; border-color: var(--accent); box-shadow: 0 0 0 .22rem rgba(33,182,168,.16); }
        .rp-search .hint { font-size: 12.5px; color: var(--muted); margin-top: 8px; }
        .rp-btn {
            height: 50px; border: 0; border-radius: 12px; color: #fff; font-weight: 650; padding: 0 26px;
            display: inline-flex; align-items: center; gap: 8px; width: 100%; justify-content: center;
            background: linear-gradient(120deg, var(--brand), #17566a);
            box-shadow: 0 12px 24px -12px rgba(15,48,64,.6);
        }
        .rp-btn:hover { filter: brightness(1.07); }
        .rp-btn i { color: var(--accent); }

        /* Student band */
        .rp-student { display: flex; align-items: center; gap: 18px; }
        .rp-avatar { width: 60px; height: 60px; flex: none; border-radius: 16px; display: grid; place-items: center; background: var(--brand-soft); color: var(--brand); font-size: 30px; }
        .rp-student .name { font-size: 19px; font-weight: 750; color: var(--brand); line-height: 1.2; }
        .rp-student .meta { font-size: 13px; color: var(--muted); margin-top: 3px; display: flex; flex-wrap: wrap; gap: 4px 10px; }
        .rp-student .meta span { display: inline-flex; align-items: center; gap: 4px; }
        .rp-due { margin-left: auto; text-align: center; padding: 10px 18px; border-radius: 13px; background: var(--brand-tint); min-width: 120px; }
        .rp-due .lbl { font-size: 11px; text-transform: uppercase; letter-spacing: .06em; color: var(--muted); }
        .rp-due .val { font-size: 20px; font-weight: 750; }

        /* Section label */
        .rp-section { color: rgba(255,255,255,.9); font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: .1em; margin: 26px 4px 12px; display: flex; align-items: center; gap: 8px; }

        /* Exam result card */
        .rp-exam-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 16px 22px; border-bottom: 1px solid var(--line); }
        .rp-exam-head .t { font-size: 16px; font-weight: 700; color: var(--brand); }
        .rp-exam-head .d { font-size: 12.5px; color: var(--muted); margin-top: 2px; }
        .rp-grade { text-align: center; padding: 7px 16px; border-radius: 12px; background: linear-gradient(135deg, var(--brand), #17566a); color: #fff; flex: none; }
        .rp-grade .g { font-size: 17px; font-weight: 750; line-height: 1; }
        .rp-grade .p { font-size: 11px; opacity: .85; margin-top: 3px; }

        .rp-subs { padding: 8px 22px 6px; }
        .rp-sub { padding: 11px 0; border-bottom: 1px dashed var(--line); }
        .rp-sub:last-child { border-bottom: 0; }
        .rp-sub-top { display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 7px; }
        .rp-sub-name { font-size: 14.5px; font-weight: 600; color: #223038; }
        .rp-sub-mark { font-size: 13.5px; font-weight: 600; color: var(--brand); }
        .rp-sub-mark.absent { color: var(--danger); font-weight: 600; }
        .rp-bar { height: 7px; border-radius: 6px; background: #eaeef0; overflow: hidden; }
        .rp-bar > span { display: block; height: 100%; border-radius: 6px; background: linear-gradient(90deg, var(--accent), #1a978c); }
        .rp-bar > span.low { background: linear-gradient(90deg, #ef6b6b, #dc2626); }

        .rp-total { display: flex; justify-content: space-between; align-items: center; padding: 15px 22px; background: var(--brand-tint); font-weight: 750; color: var(--brand); }
        .rp-total .num { font-size: 16px; }

        .rp-foot { text-align: center; margin-top: 26px; }
        .rp-foot a { color: rgba(255,255,255,.7); font-size: 13px; text-decoration: none; }
        .rp-foot a:hover { color: #fff; }
        .rp-foot .sep { color: rgba(255,255,255,.3); margin: 0 6px; }

        .rp-alert { border-radius: 14px; padding: 18px 20px; font-size: 14.5px; display: flex; align-items: center; gap: 10px; }

        @media (max-width: 575px) {
            .rp-student { flex-wrap: wrap; }
            .rp-due { margin-left: 0; width: 100%; }
        }
    </style>
</head>
<body>
<div class="rp">
    <div class="rp-head">
        <div class="rp-logo">
            @if($branding['logo'])
                <img src="{{ asset('storage/'.$branding['logo']) }}" alt="logo">
            @else
                <i class="bi bi-mortarboard-fill"></i>
            @endif
        </div>
        <h1>{{ app()->getLocale()==='bn' ? $branding['name_bn'] : $branding['name'] }}</h1>
        <p>{{ __('Parent Portal') }} — {{ __('Check Result') }}</p>
    </div>

    {{-- Search --}}
    <div class="rp-card">
        <div class="rp-card-pad rp-search">
            <form method="POST" action="{{ route('public.result.lookup') }}">
                @csrf
                <label class="d-block">{{ __('Student ID') }}</label>
                <div class="row g-2 align-items-start">
                    <div class="col-sm-8">
                        <div class="rp-input-wrap">
                            <i class="bi bi-person-vcard"></i>
                            <input name="student_id" value="{{ old('student_id') }}" class="form-control" placeholder="STD-2025-0001" required autofocus>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <button class="rp-btn"><i class="bi bi-search"></i> {{ __('Check Result') }}</button>
                    </div>
                </div>
                <div class="hint"><i class="bi bi-info-circle"></i> {{ __('Enter the Student ID printed on the ID card.') }}</div>
            </form>
        </div>
    </div>

    @if(!empty($searched))
        @if(!$student)
            <div class="rp-card"><div class="rp-alert" style="background:#fdeaea;color:#a01b1b">
                <i class="bi bi-exclamation-triangle-fill"></i> {{ __('No student found with this ID.') }}
            </div></div>
        @else
            @php $cur = \App\Models\Setting::get('currency_symbol','৳'); @endphp

            {{-- Student band --}}
            <div class="rp-card">
                <div class="rp-card-pad rp-student">
                    <div class="rp-avatar"><i class="bi bi-mortarboard"></i></div>
                    <div>
                        <div class="name">{{ $student->localizedName() }}</div>
                        <div class="meta">
                            <span><i class="bi bi-hash"></i>{{ $student->student_id }}</span>
                            <span><i class="bi bi-diagram-3"></i>{{ $student->academicClass?->localizedName() }}</span>
                            <span><i class="bi bi-123"></i>{{ __('Roll') }}: {{ $student->roll ?? '-' }}</span>
                        </div>
                    </div>
                    <div class="rp-due">
                        <div class="lbl">{{ __('Total Due') }}</div>
                        <div class="val {{ $totalDue > 0 ? 'text-danger' : 'text-success' }}">{{ $cur }}{{ number_format($totalDue) }}</div>
                    </div>
                </div>
            </div>

            <div class="rp-section"><i class="bi bi-clipboard-data"></i> {{ __('Results') }}</div>

            @forelse($results as $res)
                <div class="rp-card">
                    <div class="rp-exam-head">
                        <div>
                            <div class="t">{{ $res['exam'] }}</div>
                            @if($res['date'])<div class="d"><i class="bi bi-calendar3"></i> {{ $res['date'] }}</div>@endif
                        </div>
                        <div class="rp-grade">
                            <div class="g">{{ $res['grade'] }}</div>
                            <div class="p">{{ $res['percentage'] }}%</div>
                        </div>
                    </div>
                    <div class="rp-subs">
                        @foreach($res['subjects'] as $sub)
                            @php $pct = $sub['full'] > 0 ? min(100, $sub['obtained'] / $sub['full'] * 100) : 0; @endphp
                            <div class="rp-sub">
                                <div class="rp-sub-top">
                                    <span class="rp-sub-name">{{ $sub['name'] }}</span>
                                    @if($sub['absent'])
                                        <span class="rp-sub-mark absent">{{ __('Absent') }}</span>
                                    @else
                                        <span class="rp-sub-mark">{{ rtrim(rtrim(number_format($sub['obtained'],2),'0'),'.') }} <span class="text-muted fw-normal">/ {{ rtrim(rtrim(number_format($sub['full'],2),'0'),'.') }}</span></span>
                                    @endif
                                </div>
                                <div class="rp-bar"><span class="{{ $pct < 33 ? 'low' : '' }}" style="width: {{ $sub['absent'] ? 0 : $pct }}%"></span></div>
                            </div>
                        @endforeach
                    </div>
                    <div class="rp-total">
                        <span>{{ __('Total') }}</span>
                        <span class="num">{{ rtrim(rtrim(number_format($res['obtained'],2),'0'),'.') }} / {{ rtrim(rtrim(number_format($res['full'],2),'0'),'.') }}</span>
                    </div>
                </div>
            @empty
                <div class="rp-card"><div class="rp-alert" style="background:#e8f2f8;color:#1c5670">
                    <i class="bi bi-info-circle-fill"></i> {{ __('No published results available yet.') }}
                </div></div>
            @endforelse
        @endif
    @endif

    <div class="rp-foot">
        <a href="{{ route('locale.switch','en') }}">English</a><span class="sep">·</span>
        <a href="{{ route('locale.switch','bn') }}">বাংলা</a><span class="sep">·</span>
        <a href="{{ route('login') }}">{{ __('Login') }}</a>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
