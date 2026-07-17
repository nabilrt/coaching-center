@extends('layouts.app')
@section('title', __('Marks Entry'))

@section('content')
<div class="page-head">
    <h2><i class="bi bi-pencil-square"></i> {{ __('Marks Entry') }}</h2>
    <div class="spacer"></div>
    <a href="{{ route('exams.show',$exam) }}" class="btn btn-outline-brand btn-sm"><i class="bi bi-arrow-left"></i> {{ __('Back') }}</a>
</div>

<div class="card mb-3">
    <div class="card-body d-flex flex-wrap gap-4 align-items-center">
        <div>
            <div class="small text-muted">{{ __('Exam') }}</div>
            <div class="fw-semibold text-brand">{{ $exam->localizedName() }}</div>
        </div>
        <div>
            <div class="small text-muted">{{ __('Type') }}</div>
            <span class="badge badge-soft">{{ __(ucwords(str_replace('_',' ',$exam->type))) }}</span>
        </div>
        <div>
            <div class="small text-muted">{{ __('Class') }}</div>
            <div class="fw-semibold">{{ $exam->academicClass?->localizedName() }}</div>
        </div>
        <div>
            <div class="small text-muted">{{ __('Exam Date') }}</div>
            <div class="fw-semibold">{{ optional($exam->exam_date)->format('d M Y') ?? '-' }}</div>
        </div>
    </div>
</div>

@if($students->isEmpty())
    <div class="alert alert-warning">{{ __('No active students found for this class/batch.') }}</div>
@else
<form method="POST" action="{{ route('marks.store',$exam) }}">
    @csrf
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>{{ __('Enter Marks') }} <span class="text-muted small">({{ $students->count() }} {{ __('students') }})</span></span>
            <button type="submit" class="btn btn-brand btn-sm"><i class="bi bi-check-lg"></i> {{ __('Save Marks') }}</button>
        </div>
        <div class="card-body p-0 table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead>
                    <tr>
                        <th style="width:70px">{{ __('Roll') }}</th>
                        <th>{{ __('Student') }}</th>
                        @foreach($exam->examSubjects as $es)
                            <th class="text-center">
                                {{ $es->subject->localizedName() }}
                                <div class="small text-muted fw-normal">/{{ rtrim(rtrim(number_format($es->full_marks,2),'0'),'.') }}</div>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                @foreach($students as $student)
                    <tr>
                        <td class="fw-semibold">{{ $student->roll ?: '-' }}</td>
                        <td>
                            {{ $student->localizedName() }}
                            <div class="small text-muted">{{ $student->student_id }}</div>
                        </td>
                        @foreach($exam->examSubjects as $es)
                            @php $m = $existing->get($student->id.'-'.$es->id); @endphp
                            <td class="text-center" style="min-width:120px">
                                <div class="input-group input-group-sm">
                                    <input type="number" step="0.01" min="0" max="{{ $es->full_marks }}"
                                        name="marks[{{ $student->id }}][{{ $es->id }}][obtained]"
                                        value="{{ $m && !$m->is_absent ? rtrim(rtrim(number_format($m->obtained_marks,2),'0'),'.') : '' }}"
                                        class="form-control text-center mark-input" placeholder="0"
                                        {{ $m && $m->is_absent ? 'disabled' : '' }}>
                                </div>
                                <div class="form-check d-inline-block mt-1">
                                    <input type="checkbox" class="form-check-input absent-toggle"
                                        name="marks[{{ $student->id }}][{{ $es->id }}][absent]" value="1"
                                        id="abs{{ $student->id }}_{{ $es->id }}" {{ $m && $m->is_absent ? 'checked' : '' }}>
                                    <label class="form-check-label small text-muted" for="abs{{ $student->id }}_{{ $es->id }}">{{ __('Absent') }}</label>
                                </div>
                            </td>
                        @endforeach
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-body d-flex justify-content-between">
            <div class="text-muted small">{{ __('Tick "Absent" to mark a student absent for that subject.') }}</div>
            <button type="submit" class="btn btn-brand"><i class="bi bi-check-lg"></i> {{ __('Save Marks') }}</button>
        </div>
    </div>
</form>

<div class="mt-3">
    <form method="POST" action="{{ route('marks.sms',$exam) }}" onsubmit="return confirm('{{ __('Send marks SMS to all parents?') }}')">
        @csrf
        <button class="btn btn-outline-brand"><i class="bi bi-chat-dots"></i> {{ __('Send Marks to Parents') }}</button>
        <span class="text-muted small ms-2">{{ __('Sends each student\'s score to the guardian phone via SMS.') }}</span>
    </form>
</div>
@endif
@endsection

@push('scripts')
<script>
    // Disable the marks input when "Absent" is ticked.
    document.querySelectorAll('.absent-toggle').forEach(cb => {
        cb.addEventListener('change', e => {
            const input = e.target.closest('td').querySelector('.mark-input');
            input.disabled = e.target.checked;
            if (e.target.checked) input.value = '';
        });
    });
</script>
@endpush
