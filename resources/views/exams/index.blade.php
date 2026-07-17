@extends('layouts.app')
@section('title', __('Exams & Quizzes'))

@section('content')
<div class="page-head">
    <h2><i class="bi bi-patch-question"></i> {{ __('Exams & Quizzes') }} <span class="count-badge">{{ $exams->total() }}</span></h2>
    <div class="spacer"></div>
    <a href="{{ route('exams.create') }}" class="btn btn-brand btn-sm"><i class="bi bi-plus-lg"></i> {{ __('Create Exam / Quiz') }}</a>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('exams.index') }}" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label">{{ __('Type') }}</label>
                <select name="type" class="form-select">
                    <option value="">{{ __('All') }}</option>
                    @foreach(['quiz','class_test','term','final'] as $t)
                        <option value="{{ $t }}" @selected(request('type')===$t)>{{ __(ucwords(str_replace('_',' ',$t))) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">{{ __('Class') }}</label>
                <select name="class_id" class="form-select">
                    <option value="">{{ __('All') }}</option>
                    @foreach($classes as $c)
                        <option value="{{ $c->id }}" @selected(request('class_id')==$c->id)>{{ $c->localizedName() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-brand"><i class="bi bi-funnel"></i> {{ __('Filter') }}</button>
                <a href="{{ route('exams.index') }}" class="btn btn-outline-brand">{{ __('Reset') }}</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>{{ __('Name') }}</th>
                    <th>{{ __('Type') }}</th>
                    <th>{{ __('Class') }}</th>
                    <th>{{ __('Batch') }}</th>
                    <th>{{ __('Date') }}</th>
                    <th>{{ __('Marks Entered') }}</th>
                    <th>{{ __('Published') }}</th>
                    <th class="text-end">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody>
            @forelse($exams as $e)
                <tr>
                    <td>
                        <a href="{{ route('exams.show',$e) }}">{{ $e->localizedName() }}</a>
                        <span class="badge badge-soft">{{ __(ucwords(str_replace('_',' ',$e->type))) }}</span>
                    </td>
                    <td>{{ __(ucwords(str_replace('_',' ',$e->type))) }}</td>
                    <td>{{ $e->academicClass?->localizedName() }}</td>
                    <td>{{ $e->batch?->localizedName() ?? '-' }}</td>
                    <td>{{ $e->exam_date ? \Illuminate\Support\Carbon::parse($e->exam_date)->format('d M Y') : '-' }}</td>
                    <td>{{ $e->marks_count }}</td>
                    <td>
                        @if($e->is_published)
                            <span class="badge bg-paid">{{ __('Published') }}</span>
                        @else
                            <span class="badge bg-secondary">{{ __('Draft') }}</span>
                        @endif
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('marks.entry',$e) }}" class="btn btn-sm btn-brand" title="{{ __('Enter Marks') }}"><i class="bi bi-pencil-square"></i></a>
                        <a href="{{ route('exams.show',$e) }}" class="btn btn-sm btn-outline-brand" title="{{ __('View') }}"><i class="bi bi-eye"></i></a>
                        <form method="POST" action="{{ route('exams.publish',$e) }}" class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-outline-brand" title="{{ $e->is_published ? __('Unpublish') : __('Publish') }}">
                                <i class="bi {{ $e->is_published ? 'bi-eye-slash' : 'bi-eye' }}"></i>
                            </button>
                        </form>
                        <form method="POST" action="{{ route('exams.destroy',$e) }}" class="d-inline" onsubmit="return confirm('{{ __('Are you sure?') }}')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" title="{{ __('Delete') }}"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-muted py-3">{{ __('No records found') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $exams->links() }}</div>
@endsection
