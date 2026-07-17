@extends('layouts.app')
@section('title', __('Attendance'))

@section('content')
<div class="page-head">
    <h2><i class="bi bi-calendar-check"></i> {{ __('Attendance') }}</h2>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('attendance.index') }}" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label">{{ __('Class') }}</label>
                <select name="class_id" class="form-select" required>
                    <option value="">{{ __('Select Class') }}</option>
                    @foreach($classes as $c)
                        <option value="{{ $c->id }}" @selected(request('class_id')==$c->id)>{{ $c->localizedName() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">{{ __('Batch') }}</label>
                <select name="batch_id" class="form-select">
                    <option value="">{{ __('All') }}</option>
                    @foreach($batches as $b)
                        <option value="{{ $b->id }}" @selected(request('batch_id')==$b->id)>{{ $b->localizedName() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">{{ __('Date') }}</label>
                <input type="date" name="date" value="{{ $date }}" class="form-control">
            </div>
            <div class="col-md-3">
                <button class="btn btn-brand"><i class="bi bi-search"></i> {{ __('Load') }}</button>
            </div>
        </form>
    </div>
</div>

@if($students->isNotEmpty())
<form method="POST" action="{{ route('attendance.store') }}">
    @csrf
    <input type="hidden" name="date" value="{{ $date }}">
    <input type="hidden" name="batch_id" value="{{ request('batch_id') }}">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>{{ __('Take Attendance') }} — {{ \Carbon\Carbon::parse($date)->format('d M Y') }}</span>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-sm btn-outline-brand" id="allPresent">{{ __('Mark All Present') }}</button>
                <button type="submit" class="btn btn-sm btn-brand"><i class="bi bi-check-lg"></i> {{ __('Save') }}</button>
            </div>
        </div>
        <div class="card-body p-0 table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead>
                    <tr><th style="width:70px">{{ __('Roll') }}</th><th>{{ __('Student') }}</th><th style="width:420px">{{ __('Status') }}</th></tr>
                </thead>
                <tbody>
                @foreach($students as $student)
                    @php $cur = $existing->get($student->id)?->status; @endphp
                    <tr>
                        <td class="fw-semibold">{{ $student->roll ?: '-' }}</td>
                        <td>{{ $student->localizedName() }}<div class="small text-muted">{{ $student->student_id }}</div></td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                @foreach(['present'=>'success','absent'=>'danger','late'=>'warning','leave'=>'secondary'] as $st=>$color)
                                    <input type="radio" class="btn-check" name="status[{{ $student->id }}]" value="{{ $st }}" id="{{ $st }}{{ $student->id }}" {{ ($cur ?? 'present')===$st ? 'checked' : '' }} autocomplete="off">
                                    <label class="btn btn-outline-{{ $color }}" for="{{ $st }}{{ $student->id }}">{{ __(ucfirst($st)) }}</label>
                                @endforeach
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-body d-flex justify-content-between align-items-center">
            <div class="form-check">
                <input type="checkbox" name="notify_absent" value="1" class="form-check-input" id="notifyAbsent" checked>
                <label class="form-check-label" for="notifyAbsent">{{ __('Send SMS to guardians of absent / late students') }}</label>
            </div>
            <button type="submit" class="btn btn-brand"><i class="bi bi-check-lg"></i> {{ __('Save Attendance') }}</button>
        </div>
    </div>
</form>
@elseif(request('class_id'))
    <div class="alert alert-warning">{{ __('No active students found for this class/batch.') }}</div>
@endif
@endsection

@push('scripts')
<script>
    document.getElementById('allPresent')?.addEventListener('click', () => {
        document.querySelectorAll('input[value="present"]').forEach(r => r.checked = true);
    });
</script>
@endpush
