@extends('layouts.app')
@section('title', __('Report Cards'))

@section('content')
<div class="page-head">
    <h2><i class="bi bi-trophy"></i> {{ $exam->localizedName() }}</h2>
    <div class="spacer"></div>
    @if(!$exam->is_published)
        <form method="POST" action="{{ route('exams.publish',$exam) }}" class="d-inline">
            @csrf
            <button class="btn btn-brand btn-sm"><i class="bi bi-eye"></i> {{ __('Publish Results') }}</button>
        </form>
    @else
        <span class="badge bg-paid align-self-center">{{ __('Published') }}</span>
    @endif
    <a href="{{ route('exams.merit',$exam) }}" target="_blank" class="btn btn-outline-brand btn-sm" title="{{ __('Printable ranked merit list for the notice board') }}"><i class="bi bi-printer"></i> {{ __('Print Merit List') }}</a>
    <a href="{{ route('reportcards.index') }}" class="btn btn-outline-brand btn-sm"><i class="bi bi-arrow-left"></i> {{ __('Back') }}</a>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between">
        <span>{{ __('Merit List') }} — {{ $exam->academicClass?->localizedName() }}</span>
        <span class="text-muted small">{{ $results->count() }} {{ __('students') }}</span>
    </div>
    <div class="card-body p-0 table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th>{{ __('Position') }}</th>
                    <th>{{ __('Roll') }}</th>
                    <th>{{ __('Student') }}</th>
                    @foreach($exam->examSubjects as $es)
                        <th class="text-center">{{ $es->subject->localizedName() }}</th>
                    @endforeach
                    <th class="text-end">{{ __('Total') }}</th>
                    <th class="text-center">{{ __('GPA') }}</th>
                    <th class="text-center">{{ __('Grade') }}</th>
                    <th class="text-center">{{ __('Result') }}</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            @forelse($results as $r)
                <tr>
                    <td><span class="badge badge-soft">{{ $r['position'] }}</span></td>
                    <td>{{ $r['student']->roll ?: '-' }}</td>
                    <td>{{ $r['student']->localizedName() }}<div class="small text-muted">{{ $r['student']->student_id }}</div></td>
                    @foreach($r['rows'] as $row)
                        <td class="text-center {{ $row['is_fail'] ? 'text-danger fw-semibold' : '' }}">
                            {{ $row['absent'] ? __('Abs') : rtrim(rtrim(number_format($row['obtained'],2),'0'),'.') }}
                        </td>
                    @endforeach
                    <td class="text-end fw-semibold">{{ rtrim(rtrim(number_format($r['obtained'],2),'0'),'.') }}/{{ rtrim(rtrim(number_format($r['full_total'],2),'0'),'.') }}</td>
                    <td class="text-center">{{ $r['gpa'] }}</td>
                    <td class="text-center"><span class="badge badge-soft">{{ $r['grade'] }}</span></td>
                    <td class="text-center">
                        @if($r['passed'])<span class="badge bg-paid">{{ __('Pass') }}</span>
                        @else<span class="badge bg-unpaid">{{ __('Fail') }}</span>@endif
                    </td>
                    <td class="text-end">
                        <a href="{{ route('reportcards.student',[$exam,$r['student']]) }}" target="_blank" class="btn btn-sm btn-outline-brand" title="{{ __('Report Card') }}"><i class="bi bi-file-earmark-text"></i></a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="{{ 8 + $exam->examSubjects->count() }}" class="text-center text-muted py-4">{{ __('No marks entered yet.') }} <a href="{{ route('marks.entry',$exam) }}">{{ __('Enter Marks') }}</a></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
