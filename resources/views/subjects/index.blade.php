@extends('layouts.app')
@section('title', __('Subjects'))

@section('content')
<div class="page-head">
    <h2><i class="bi bi-journals"></i> {{ __('Subjects') }} <span class="count-badge">{{ $subjects->total() }}</span></h2>
    <div class="spacer"></div>
    <a href="{{ route('subjects.create') }}" class="btn btn-brand btn-sm"><i class="bi bi-plus-lg"></i> {{ __('Add New') }}</a>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('subjects.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">{{ __('Class') }}</label>
                <select name="class_id" class="form-select" onchange="this.form.submit()">
                    <option value="">{{ __('All') }}</option>
                    @foreach($classes as $c)
                        <option value="{{ $c->id }}" @selected(request('class_id')==$c->id)>{{ $c->localizedName() }}</option>
                    @endforeach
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
                    <th>{{ __('Name') }}</th>
                    <th>{{ __('Class') }}</th>
                    <th>{{ __('Teacher') }}</th>
                    <th>{{ __('Full Marks') }}</th>
                    <th>{{ __('Pass Marks') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th class="text-end">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($subjects as $s)
                    <tr>
                        <td>
                            <div>{{ $s->localizedName() }}</div>
                            @if($s->code)<div class="small text-muted">{{ $s->code }}</div>@endif
                        </td>
                        <td>{{ $s->academicClass?->localizedName() }}</td>
                        <td>{{ $s->teacher?->name ?? '-' }}</td>
                        <td>{{ $s->full_marks }}</td>
                        <td>{{ $s->pass_marks }}</td>
                        <td>
                            @if($s->is_active)
                                <span class="badge bg-paid">{{ __('Active') }}</span>
                            @else
                                <span class="badge bg-unpaid">{{ __('Inactive') }}</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('subjects.edit',$s) }}" class="btn btn-sm btn-outline-brand" title="{{ __('Edit') }}"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('subjects.destroy',$s) }}" class="d-inline" onsubmit="return confirm('{{ __('Are you sure?') }}')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="{{ __('Delete') }}"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-3">{{ __('No records found') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $subjects->links() }}</div>
@endsection
