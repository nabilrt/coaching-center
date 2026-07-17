@extends('layouts.app')
@section('title', __('SMS Logs'))

@section('content')
<div class="row g-3 mb-3">
    <div class="col-6 col-lg-4">
        <div class="stat-card bg-brand-2">
            <i class="bi bi-list-check stat-icon"></i>
            <div class="stat-value">{{ number_format($stats['total']) }}</div>
            <div class="stat-label">{{ __('Total') }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-4">
        <div class="stat-card bg-ok">
            <i class="bi bi-check-circle stat-icon"></i>
            <div class="stat-value">{{ number_format($stats['sent']) }}</div>
            <div class="stat-label">{{ __('Sent') }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-4">
        <div class="stat-card bg-warn">
            <i class="bi bi-x-circle stat-icon"></i>
            <div class="stat-value">{{ number_format($stats['failed']) }}</div>
            <div class="stat-label">{{ __('Failed') }}</div>
        </div>
    </div>
</div>

<div class="page-head">
    <h2><i class="bi bi-list-check"></i> {{ __('SMS Logs') }} <span class="count-badge">{{ $logs->total() }}</span></h2>
    <div class="spacer"></div>
    <a href="{{ route('sms.compose') }}" class="btn btn-brand btn-sm"><i class="bi bi-chat-dots"></i> {{ __('Send SMS') }}</a>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('sms.logs') }}" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label">{{ __('Type') }}</label>
                <select name="type" class="form-select">
                    <option value="">{{ __('All') }}</option>
                    @foreach(['quiz','fee','attendance','payment','admission','bulk','manual'] as $t)
                        <option value="{{ $t }}" @selected(request('type')===$t)>{{ __(ucfirst($t)) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-5">
                <label class="form-label">{{ __('Status') }}</label>
                <select name="status" class="form-select">
                    <option value="">{{ __('All') }}</option>
                    <option value="sent" @selected(request('status')==='sent')>{{ __('Sent') }}</option>
                    <option value="failed" @selected(request('status')==='failed')>{{ __('Failed') }}</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-outline-brand w-100"><i class="bi bi-funnel"></i> {{ __('Filter') }}</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>{{ __('Time') }}</th>
                    <th>{{ __('Recipient') }}</th>
                    <th>{{ __('Type') }}</th>
                    <th>{{ __('Message') }}</th>
                    <th>{{ __('Segments') }}</th>
                    <th>{{ __('Status') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td>{{ $log->created_at?->format('d M Y h:i A') }}</td>
                        <td>
                            <div>{{ $log->student?->localizedName() ?? $log->recipient }}</div>
                            @if($log->student)<div class="small text-muted">{{ $log->recipient }}</div>@endif
                        </td>
                        <td><span class="badge badge-soft">{{ __(ucfirst($log->type)) }}</span></td>
                        <td>{{ \Illuminate\Support\Str::limit($log->message, 60) }}</td>
                        <td>{{ $log->sms_count }}</td>
                        <td>
                            @if($log->status === 'sent')
                                <span class="badge bg-paid">{{ __('Sent') }}</span>
                            @else
                                <span class="badge bg-unpaid">{{ __('Failed') }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-3">{{ __('No records found') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $logs->links() }}</div>
@endsection
