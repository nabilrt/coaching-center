@extends('layouts.app')
@section('title', __('Dashboard'))

@section('content')
@php $cur = \App\Models\Setting::get('currency_symbol','৳'); @endphp

@canany(['students.manage','fees.manage','attendance.manage','exams.manage','sms.manage'])
<div class="quick-actions">
    @can('students.manage')
        <a href="{{ route('admissions.create') }}" class="quick-action"><i class="bi bi-person-plus"></i> {{ __('New Admission') }}</a>
    @endcan
    @can('fees.manage')
        <a href="{{ route('fees.index') }}" class="quick-action"><i class="bi bi-receipt"></i> {{ __('Invoices') }}</a>
    @endcan
    @can('attendance.manage')
        <a href="{{ route('attendance.index') }}" class="quick-action"><i class="bi bi-calendar-check"></i> {{ __('Take Attendance') }}</a>
    @endcan
    @can('exams.manage')
        <a href="{{ route('exams.create') }}" class="quick-action"><i class="bi bi-patch-question"></i> {{ __('Create Exam / Quiz') }}</a>
    @endcan
    @can('sms.manage')
        <a href="{{ route('sms.compose') }}" class="quick-action"><i class="bi bi-chat-dots"></i> {{ __('Send SMS') }}</a>
    @endcan
</div>
@endcanany

<div class="row g-3 mb-3">
    <div class="col-6 col-lg-3">
        <div class="stat-card bg-brand-2">
            <i class="bi bi-people-fill stat-icon"></i>
            <div class="stat-value">{{ number_format($stats['students']) }}</div>
            <div class="stat-label">{{ __('Total Students') }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card bg-ok">
            <i class="bi bi-cash-stack stat-icon"></i>
            <div class="stat-value">{{ $cur }}{{ number_format($stats['month_collection']) }}</div>
            <div class="stat-label">{{ __('This Month Collection') }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card bg-warn">
            <i class="bi bi-exclamation-circle stat-icon"></i>
            <div class="stat-value">{{ $cur }}{{ number_format($stats['total_due']) }}</div>
            <div class="stat-label">{{ __('Total Due') }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card bg-info2">
            <i class="bi bi-diagram-3 stat-icon"></i>
            <div class="stat-value">{{ number_format($stats['classes']) }}</div>
            <div class="stat-label">{{ __('Total Classes') }}</div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header">{{ __('Collection (last 6 months)') }}</div>
            <div class="card-body"><canvas id="trendChart" height="110"></canvas></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between">
                <span>{{ __('Fee Defaulters') }}</span>
                <a href="{{ route('fees.index', ['status'=>'unpaid']) }}" class="small">{{ __('View') }}</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <tbody>
                    @forelse($defaulters as $s)
                        <tr>
                            <td>
                                <a href="{{ route('students.show',$s) }}">{{ $s->localizedName() }}</a>
                                <div class="small text-muted">{{ $s->academicClass?->localizedName() }}</div>
                            </td>
                            <td class="text-end text-danger fw-semibold">{{ $cur }}{{ number_format($s->totalDue()) }}</td>
                        </tr>
                    @empty
                        <tr><td class="text-center text-muted py-3">{{ __('No records found') }}</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mt-0">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">{{ __('Recent Payments') }}</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead><tr><th>{{ __('Receipt No') }}</th><th>{{ __('Student') }}</th><th class="text-end">{{ __('Amount') }}</th></tr></thead>
                    <tbody>
                    @forelse($recentPayments as $p)
                        <tr>
                            <td>{{ $p->receipt_no }}</td>
                            <td>{{ $p->student?->localizedName() }}</td>
                            <td class="text-end">{{ $cur }}{{ number_format($p->amount) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted py-3">{{ __('No records found') }}</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">{{ __('Recent Admissions') }}</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead><tr><th>{{ __('Student ID') }}</th><th>{{ __('Name') }}</th><th>{{ __('Class') }}</th></tr></thead>
                    <tbody>
                    @forelse($recentAdmissions as $s)
                        <tr>
                            <td>{{ $s->student_id }}</td>
                            <td><a href="{{ route('students.show',$s) }}">{{ $s->localizedName() }}</a></td>
                            <td>{{ $s->academicClass?->localizedName() }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted py-3">{{ __('No records found') }}</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    new Chart(document.getElementById('trendChart'), {
        type: 'bar',
        data: {
            labels: @json(collect($trend)->pluck('label')),
            datasets: [{
                label: '{{ __('Collection') }}',
                data: @json(collect($trend)->pluck('total')),
                backgroundColor: '#0F3040', borderRadius: 6, maxBarThickness: 46
            }]
        },
        options: { plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true}} }
    });
</script>
@endpush
