@extends('layouts.app')
@section('title', __('Create Exam / Quiz'))

@section('content')
<div class="page-head">
    <h2><i class="bi bi-patch-question"></i> {{ __('Create Exam / Quiz') }}</h2>
    <div class="spacer"></div>
    <a href="{{ route('exams.index') }}" class="btn btn-outline-brand btn-sm"><i class="bi bi-arrow-left"></i> {{ __('Back') }}</a>
</div>

<form method="POST" action="{{ route('exams.store') }}">
    @csrf
    <div class="row g-3">
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header">{{ __('Exam Details') }}</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label required">{{ __('Exam Name') }}</label>
                        <input name="name" value="{{ old('name') }}" class="form-control" placeholder="{{ __('e.g. Weekly Quiz - Algebra') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('Name (Bangla)') }}</label>
                        <input name="name_bn" value="{{ old('name_bn') }}" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">{{ __('Exam Type') }}</label>
                        <select name="type" class="form-select" required>
                            <option value="quiz" @selected(old('type','quiz')=='quiz')>{{ __('Quiz') }}</option>
                            <option value="class_test" @selected(old('type')=='class_test')>{{ __('Class Test') }}</option>
                            <option value="term" @selected(old('type')=='term')>{{ __('Term Exam') }}</option>
                            <option value="final" @selected(old('type')=='final')>{{ __('Final Exam') }}</option>
                        </select>
                        <div class="form-text">{{ __('Quiz / Class Test → single-subject marks SMS. Term / Final → multi-subject report card.') }}</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">{{ __('Class') }}</label>
                        <select name="academic_class_id" id="classSelect" class="form-select" required>
                            <option value="">{{ __('Select Class') }}</option>
                            @foreach($classes as $c)
                                <option value="{{ $c->id }}" @selected(old('academic_class_id')==$c->id)>{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('Batch') }}</label>
                        <select name="batch_id" id="batchSelect" class="form-select">
                            <option value="">{{ __('All') }}</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('Exam Date') }}</label>
                        <input type="date" name="exam_date" value="{{ old('exam_date', now()->toDateString()) }}" class="form-control">
                    </div>
                    <div class="mb-0">
                        <label class="form-label">{{ __('Description') }}</label>
                        <textarea name="description" class="form-control" rows="2">{{ old('description') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card">
                <div class="card-header">{{ __('Subjects & Marks') }}</div>
                <div class="card-body">
                    <p class="text-muted small">{{ __('Select the subjects included in this exam and set their marks.') }}</p>
                    <div id="subjectList">
                        <div class="text-muted text-center py-4" id="noClassMsg">{{ __('Select a class to load its subjects.') }}</div>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-brand w-100 mt-3 py-2"><i class="bi bi-check-lg"></i> {{ __('Create & Enter Marks') }}</button>
        </div>
    </div>
</form>
@endsection

@php
    $subjectsByClass = $subjects->groupBy('academic_class_id')
        ->map(fn ($g) => $g->map(fn ($s) => ['id' => $s->id, 'name' => $s->name, 'full' => (float) $s->full_marks, 'pass' => (float) $s->pass_marks])->values());
    $batchesByClass = $batches->groupBy('academic_class_id')
        ->map(fn ($g) => $g->map(fn ($b) => ['id' => $b->id, 'name' => $b->name])->values());
@endphp
@push('scripts')
<script>
    const subjectsByClass = @json($subjectsByClass);
    const batchesByClass = @json($batchesByClass);
    const classSel = document.getElementById('classSelect');
    const batchSel = document.getElementById('batchSelect');
    const list = document.getElementById('subjectList');

    function render() {
        const cid = classSel.value;
        // batches
        batchSel.innerHTML = '<option value="">{{ __('All') }}</option>';
        (batchesByClass[cid] || []).forEach(b => {
            const o = document.createElement('option'); o.value=b.id; o.textContent=b.name; batchSel.appendChild(o);
        });
        // subjects
        const subs = subjectsByClass[cid] || [];
        if (!cid || subs.length === 0) {
            list.innerHTML = '<div class="text-muted text-center py-4">{{ __('No subjects found for this class.') }}</div>';
            return;
        }
        let html = '<table class="table table-sm align-middle mb-0"><thead><tr>'
            + '<th style="width:40px"></th><th>{{ __('Subject') }}</th>'
            + '<th style="width:120px">{{ __('Full Marks') }}</th><th style="width:120px">{{ __('Pass Marks') }}</th></tr></thead><tbody>';
        subs.forEach(s => {
            html += `<tr>
                <td><input type="checkbox" class="form-check-input sub-check" checked data-id="${s.id}"></td>
                <td>${s.name}<input type="hidden" name="subjects[${s.id}][subject_id]" value="${s.id}"></td>
                <td><input type="number" step="0.01" min="1" name="subjects[${s.id}][full_marks]" value="${s.full}" class="form-control form-control-sm"></td>
                <td><input type="number" step="0.01" min="0" name="subjects[${s.id}][pass_marks]" value="${s.pass}" class="form-control form-control-sm"></td>
            </tr>`;
        });
        html += '</tbody></table>';
        list.innerHTML = html;
        bindChecks();
    }

    function bindChecks() {
        document.querySelectorAll('.sub-check').forEach(cb => {
            cb.addEventListener('change', e => {
                const row = e.target.closest('tr');
                row.querySelectorAll('input:not(.sub-check)').forEach(i => i.disabled = !e.target.checked);
                row.style.opacity = e.target.checked ? '1' : '.5';
            });
        });
    }

    classSel.addEventListener('change', render);
    if (classSel.value) render();
</script>
@endpush
