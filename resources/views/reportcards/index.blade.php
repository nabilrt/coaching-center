@extends('layouts.app')
@section('title', __('Report Cards'))

@section('content')
<div class="page-head">
    <h2><i class="bi bi-file-earmark-text"></i> {{ __('Report Cards') }} <span class="count-badge">{{ $exams->total() }}</span></h2>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>{{ __('Exam') }}</th>
                    <th>{{ __('Class') }}</th>
                    <th>{{ __('Type') }}</th>
                    <th>{{ __('Date') }}</th>
                    <th>{{ __('Marks Entered') }}</th>
                    <th class="text-end">{{ __('Action') }}</th>
                </tr>
            </thead>
            <tbody>
            @forelse($exams as $e)
                <tr>
                    <td>{{ $e->localizedName() }}</td>
                    <td>{{ $e->academicClass?->localizedName() }}</td>
                    <td><span class="badge badge-soft">{{ __(ucwords(str_replace('_',' ',$e->type))) }}</span></td>
                    <td>{{ $e->exam_date ? \Illuminate\Support\Carbon::parse($e->exam_date)->format('d M Y') : '-' }}</td>
                    <td>{{ $e->marks_count }}</td>
                    <td class="text-end">
                        <a href="{{ route('reportcards.exam',$e) }}" class="btn btn-sm btn-brand"><i class="bi bi-file-earmark-text"></i> {{ __('View Results') }}</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-3">{{ __('No records found') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $exams->links() }}</div>
@endsection
