<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('Dashboard')) &mdash; {{ $branding['name'] }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @include('layouts.theme')
</head>
<body>
<div class="app-wrapper">
    {{-- Sidebar --}}
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            @if($branding['logo'])
                <img src="{{ asset('storage/'.$branding['logo']) }}" alt="logo">
            @else
                <i class="bi bi-mortarboard-fill"></i>
            @endif
            <span>{{ app()->getLocale() === 'bn' ? $branding['name_bn'] : $branding['name'] }}</span>
        </div>
        <nav class="sidebar-nav">
            @php $r = Route::currentRouteName(); @endphp
            <a href="{{ route('dashboard') }}" class="{{ $r==='dashboard'?'active':'' }}"><i class="bi bi-grid-1x2"></i> {{ __('Dashboard') }}</a>

            @canany(['students.view','students.manage','attendance.manage'])
                <div class="nav-label">{{ __('Students') }}</div>
                @can('students.manage')
                    <a href="{{ route('admissions.create') }}" class="{{ $r==='admissions.create'?'active':'' }}"><i class="bi bi-person-plus"></i> {{ __('New Admission') }}</a>
                @endcan
                @can('students.view')
                    <a href="{{ route('students.index') }}" class="{{ str_starts_with($r??'','students.')?'active':'' }}"><i class="bi bi-people"></i> {{ __('Students') }}</a>
                @endcan
                @can('students.manage')
                    <a href="{{ route('rolls.index') }}" class="{{ $r==='rolls.index'?'active':'' }}"><i class="bi bi-123"></i> {{ __('Roll Assignment') }}</a>
                @endcan
                @can('attendance.manage')
                    <a href="{{ route('attendance.index') }}" class="{{ $r==='attendance.index'?'active':'' }}"><i class="bi bi-calendar-check"></i> {{ __('Attendance') }}</a>
                @endcan
            @endcanany

            @canany(['exams.manage','reportcards.view','routines.view'])
                <div class="nav-label">{{ __('Academics') }}</div>
                @can('routines.view')
                    <a href="{{ route('routines.index') }}" class="{{ str_starts_with($r??'','routines.')?'active':'' }}"><i class="bi bi-calendar3-week"></i> {{ __('Class Routine') }}</a>
                @endcan
                @can('exams.manage')
                    <a href="{{ route('exams.index') }}" class="{{ str_starts_with($r??'','exams.')||str_starts_with($r??'','marks.')?'active':'' }}"><i class="bi bi-patch-question"></i> {{ __('Exams & Quizzes') }}</a>
                @endcan
                @can('reportcards.view')
                    <a href="{{ route('reportcards.index') }}" class="{{ str_starts_with($r??'','reportcards.')?'active':'' }}"><i class="bi bi-file-earmark-text"></i> {{ __('Report Cards') }}</a>
                @endcan
            @endcanany

            @canany(['fees.manage','payments.manage'])
                <div class="nav-label">{{ __('Fees') }}</div>
                @can('fees.manage')
                    <a href="{{ route('fees.index') }}" class="{{ str_starts_with($r??'','fees.')?'active':'' }}"><i class="bi bi-receipt"></i> {{ __('Invoices') }}</a>
                @endcan
                @can('payments.manage')
                    <a href="{{ route('payments.index') }}" class="{{ str_starts_with($r??'','payments.')?'active':'' }}"><i class="bi bi-cash-coin"></i> {{ __('Payments') }}</a>
                @endcan
            @endcanany

            @can('sms.manage')
                <div class="nav-label">{{ __('SMS') }}</div>
                <a href="{{ route('sms.compose') }}" class="{{ $r==='sms.compose'?'active':'' }}"><i class="bi bi-chat-dots"></i> {{ __('Send SMS') }}</a>
                <a href="{{ route('sms.logs') }}" class="{{ $r==='sms.logs'?'active':'' }}"><i class="bi bi-list-check"></i> {{ __('SMS Logs') }}</a>
            @endcan

            @canany(['academics.manage','teachers.manage','users.manage','roles.manage','settings.manage','backups.manage'])
                <div class="nav-label">{{ __('Setup') }}</div>
                @can('academics.manage')
                    <a href="{{ route('classes.index') }}" class="{{ str_starts_with($r??'','classes.')?'active':'' }}"><i class="bi bi-diagram-3"></i> {{ __('Classes') }}</a>
                    <a href="{{ route('subjects.index') }}" class="{{ str_starts_with($r??'','subjects.')?'active':'' }}"><i class="bi bi-journals"></i> {{ __('Subjects') }}</a>
                    <a href="{{ route('batches.index') }}" class="{{ str_starts_with($r??'','batches.')?'active':'' }}"><i class="bi bi-collection"></i> {{ __('Batches') }}</a>
                    <a href="{{ route('grades.index') }}" class="{{ $r==='grades.index'?'active':'' }}"><i class="bi bi-award"></i> {{ __('Grades') }}</a>
                @endcan
                @can('teachers.manage')
                    <a href="{{ route('teachers.index') }}" class="{{ str_starts_with($r??'','teachers.')?'active':'' }}"><i class="bi bi-person-workspace"></i> {{ __('Teachers') }}</a>
                @endcan
                @can('users.manage')
                    <a href="{{ route('users.index') }}" class="{{ str_starts_with($r??'','users.')?'active':'' }}"><i class="bi bi-person-badge"></i> {{ __('Users') }}</a>
                @endcan
                @can('roles.manage')
                    <a href="{{ route('roles.index') }}" class="{{ str_starts_with($r??'','roles.')?'active':'' }}"><i class="bi bi-shield-lock"></i> {{ __('Roles & Permissions') }}</a>
                @endcan
                @can('backups.manage')
                    <a href="{{ route('backups.index') }}" class="{{ $r==='backups.index'?'active':'' }}"><i class="bi bi-database"></i> {{ __('Backup & Restore') }}</a>
                @endcan
                @can('settings.manage')
                    <a href="{{ route('settings.edit') }}" class="{{ $r==='settings.edit'?'active':'' }}"><i class="bi bi-gear"></i> {{ __('Settings') }}</a>
                @endcan
            @endcanany
        </nav>
    </aside>

    <div class="app-main">
        {{-- Topbar --}}
        <header class="topbar">
            <button class="btn btn-sm btn-toggle" id="sidebarToggle"><i class="bi bi-list"></i></button>
            <h1 class="page-title">@yield('title', __('Dashboard'))</h1>
            <div class="topbar-right">
                <div class="dropdown lang-switch">
                    <button class="btn btn-sm btn-light dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="bi bi-translate"></i> {{ strtoupper(app()->getLocale()) }}
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('locale.switch','en') }}">English</a></li>
                        <li><a class="dropdown-item" href="{{ route('locale.switch','bn') }}">বাংলা</a></li>
                    </ul>
                </div>
                <div class="dropdown">
                    <button class="btn btn-sm btn-light dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><span class="dropdown-item-text small text-muted">{{ __(ucfirst(auth()->user()->role)) }}</span></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="dropdown-item" type="submit"><i class="bi bi-box-arrow-right"></i> {{ __('Logout') }}</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="content">
            @include('partials.flash')
            @yield('content')
        </main>
    </div>
</div>

<button id="scrollTop" title="{{ __('Back to top') }}"><i class="bi bi-arrow-up"></i></button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const sidebar = document.getElementById('sidebar');
    document.getElementById('sidebarToggle')?.addEventListener('click', () => sidebar.classList.toggle('open'));

    // Close the mobile sidebar after tapping a link.
    document.querySelectorAll('.sidebar-nav a').forEach(a => a.addEventListener('click', () => {
        if (window.innerWidth <= 992) sidebar.classList.remove('open');
    }));

    // Turn every element with a title into a styled Bootstrap tooltip.
    document.querySelectorAll('a[title], button[title]').forEach(el => {
        new bootstrap.Tooltip(el, { placement: 'top', delay: { show: 250, hide: 0 } });
    });

    // Auto-dismiss success / info flash messages after a few seconds.
    setTimeout(() => {
        document.querySelectorAll('.content .alert-success, .content .alert-info').forEach(el => {
            bootstrap.Alert.getOrCreateInstance(el).close();
        });
    }, 4500);

    // Prevent accidental double form submits and show a loading spinner.
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', e => {
            if (e.defaultPrevented) return;              // e.g. a cancelled confirm() dialog
            if (form.dataset.submitted) { e.preventDefault(); return; }
            form.dataset.submitted = '1';
            const btn = form.querySelector('[type="submit"]');
            if (btn && !btn.querySelector('.spinner-border')) {
                btn.classList.add('is-loading');
                btn.insertAdjacentHTML('afterbegin', '<span class="spinner-border spinner-border-sm me-1" role="status"></span>');
            }
        });
    });

    // Scroll-to-top button.
    const topBtn = document.getElementById('scrollTop');
    window.addEventListener('scroll', () => topBtn.classList.toggle('show', window.scrollY > 400));
    topBtn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
</script>
@stack('scripts')
</body>
</html>
