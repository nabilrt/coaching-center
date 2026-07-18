@extends('layouts.app')
@section('title', $exam->localizedName())

@section('content')
<div class="page-head">
    <h2><i class="bi bi-patch-question"></i> {{ $exam->localizedName() }}</h2>
    <div class="spacer"></div>
    <a href="{{ route('exams.index') }}" class="btn btn-outline-brand btn-sm"><i class="bi bi-arrow-left"></i> {{ __('Back') }}</a>
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">{{ __('Exam Details') }}</div>
            <div class="card-body">
                <table class="table table-sm mb-0">
                    <tbody>
                        <tr><th>{{ __('Name') }}</th><td>{{ $exam->localizedName() }}</td></tr>
                        <tr><th>{{ __('Type') }}</th><td>{{ __(ucwords(str_replace('_',' ',$exam->type))) }}</td></tr>
                        <tr><th>{{ __('Class') }}</th><td>{{ $exam->academicClass?->localizedName() }}</td></tr>
                        <tr><th>{{ __('Batch') }}</th><td>{{ $exam->batch?->localizedName() ?? '-' }}</td></tr>
                        <tr><th>{{ __('Date') }}</th><td>{{ $exam->exam_date ? \Illuminate\Support\Carbon::parse($exam->exam_date)->format('d M Y') : '-' }}</td></tr>
                        <tr><th>{{ __('Description') }}</th><td>{{ $exam->description ?: '-' }}</td></tr>
                        <tr>
                            <th>{{ __('Published') }}</th>
                            <td>
                                @if($exam->is_published)
                                    <span class="badge bg-paid">{{ __('Published') }}</span>
                                @else
                                    <span class="badge bg-secondary">{{ __('Draft') }}</span>
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">{{ __('Subjects') }}</div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>{{ __('Subject') }}</th>
                            <th class="text-end">{{ __('Full Marks') }}</th>
                            <th class="text-end">{{ __('Pass Marks') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($exam->examSubjects as $es)
                        <tr>
                            <td>{{ $es->subject?->localizedName() }}</td>
                            <td class="text-end">{{ $es->full_marks }}</td>
                            <td class="text-end">{{ $es->pass_marks }}</td>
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

@if($topStudents->isNotEmpty())
    @php
        $fmt = fn ($n) => rtrim(rtrim(number_format($n, 2), '0'), '.');
    @endphp
    <div class="row g-3 mt-0">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center gap-2">
                    <i class="bi bi-trophy-fill" style="color:#e0a020"></i> {{ __('Top 4 Students') }}
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0 align-middle">
                        <tbody>
                        @foreach($topStudents as $i => $r)
                            <tr>
                                <td style="width:44px">
                                    <span class="badge rounded-pill {{ $i === 0 ? 'bg-brand' : 'badge-soft' }}">{{ $i + 1 }}</span>
                                </td>
                                <td>
                                    <a href="{{ route('students.show',$r['student']) }}">{{ $r['student']->localizedName() }}</a>
                                    <div class="small text-muted">{{ $r['student']->student_id }} · {{ __('Roll') }}: {{ $r['student']->roll ?? '-' }}</div>
                                </td>
                                <td class="text-end">
                                    <span class="fw-semibold text-brand">{{ $fmt($r['obtained']) }}</span>
                                    <span class="text-muted small">/ {{ $fmt($r['full_total']) }}</span>
                                    <div class="small text-muted">{{ $r['percentage'] }}%</div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center gap-2">
                    <i class="bi bi-graph-down-arrow" style="color:var(--danger)"></i> {{ __('Bottom 4 Students') }}
                </div>
                @if($bottomStudents->isNotEmpty())
                    <div class="card-body p-0">
                        <table class="table table-hover mb-0 align-middle">
                            <tbody>
                            @foreach($bottomStudents as $r)
                                <tr>
                                    <td>
                                        <a href="{{ route('students.show',$r['student']) }}">{{ $r['student']->localizedName() }}</a>
                                        <div class="small text-muted">{{ $r['student']->student_id }} · {{ __('Roll') }}: {{ $r['student']->roll ?? '-' }}</div>
                                    </td>
                                    <td class="text-end">
                                        <span class="fw-semibold text-danger">{{ $fmt($r['obtained']) }}</span>
                                        <span class="text-muted small">/ {{ $fmt($r['full_total']) }}</span>
                                        <div class="small text-muted">{{ $r['percentage'] }}%</div>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="card-body text-muted text-center py-4 small">{{ __('Not enough students to rank.') }}</div>
                @endif
            </div>
        </div>
    </div>
@endif

<div class="card mt-3">
    <div class="card-body d-flex flex-wrap gap-2">
        <a href="{{ route('marks.entry',$exam) }}" class="btn btn-brand"><i class="bi bi-pencil-square"></i> {{ __('Enter/Edit Marks') }}</a>
        @can('reportcards.view')
            <a href="{{ route('exams.merit',$exam) }}" target="_blank" class="btn btn-outline-brand" title="{{ __('Printable ranked merit list for the notice board') }}"><i class="bi bi-trophy"></i> {{ __('Merit List') }}</a>
        @endcan
        <form method="POST" action="{{ route('marks.sms',$exam) }}" class="d-inline" onsubmit="return confirm('{{ __('Are you sure?') }}')">
            @csrf
            <button class="btn btn-outline-brand"><i class="bi bi-chat-dots"></i> {{ __('Send Marks to Parents') }}</button>
        </form>
        <form method="POST" action="{{ route('exams.publish',$exam) }}" class="d-inline">
            @csrf
            <button class="btn btn-outline-brand">
                <i class="bi {{ $exam->is_published ? 'bi-eye-slash' : 'bi-eye' }}"></i>
                {{ $exam->is_published ? __('Unpublish') : __('Publish') }}
            </button>
        </form>
        @if(in_array($exam->type, ['term','final']))
            <a href="{{ route('reportcards.exam',$exam) }}" class="btn btn-outline-brand"><i class="bi bi-file-earmark-text"></i> {{ __('View Report Cards') }}</a>
        @endif
    </div>
</div>
@endsection
