@extends('layouts.app')
@section('title', __('Students'))

@section('content')
<div class="page-head">
    <h2><i class="bi bi-people"></i> {{ __('Students') }} <span class="count-badge">{{ $students->total() }}</span></h2>
    <div class="spacer"></div>
    <a href="{{ route('admissions.create') }}" class="btn btn-brand btn-sm"><i class="bi bi-person-plus"></i> {{ __('New Admission') }}</a>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('students.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">{{ __('Search') }}</label>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="{{ __('Name / ID / Roll / Phone') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">{{ __('Class') }}</label>
                <select name="class_id" class="form-select">
                    <option value="">{{ __('All') }}</option>
                    @foreach($classes as $c)
                        <option value="{{ $c->id }}" @selected(request('class_id')==$c->id)>{{ $c->localizedName() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">{{ __('Batch') }}</label>
                <select name="batch_id" class="form-select">
                    <option value="">{{ __('All') }}</option>
                    @foreach($batches as $b)
                        <option value="{{ $b->id }}" @selected(request('batch_id')==$b->id)>{{ $b->localizedName() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">{{ __('Status') }}</label>
                <select name="status" class="form-select">
                    <option value="">{{ __('All') }}</option>
                    <option value="active" @selected(request('status')==='active')>{{ __('Active') }}</option>
                    <option value="inactive" @selected(request('status')==='inactive')>{{ __('Inactive') }}</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-brand"><i class="bi bi-funnel"></i> {{ __('Filter') }}</button>
                <a href="{{ route('students.index') }}" class="btn btn-outline-brand">{{ __('Reset') }}</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>{{ __('Student ID') }}</th>
                    <th>{{ __('Photo') }}</th>
                    <th>{{ __('Name') }}</th>
                    <th>{{ __('Roll') }}</th>
                    <th>{{ __('Class') }}</th>
                    <th>{{ __('Batch') }}</th>
                    <th>{{ __('Guardian') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th class="text-end">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody>
            @forelse($students as $s)
                <tr>
                    <td>{{ $s->student_id }}</td>
                    <td>
                        @if($s->photo)
                            <img src="{{ asset('storage/'.$s->photo) }}" alt="" style="width:34px;height:34px;border-radius:50%;object-fit:cover;">
                        @else
                            <i class="bi bi-person-circle" style="font-size:34px;"></i>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('students.show',$s) }}">{{ $s->localizedName() }}</a>
                        @if($s->name_bn)<div class="small text-muted">{{ $s->name_bn }}</div>@endif
                    </td>
                    <td>{{ $s->roll }}</td>
                    <td>{{ $s->academicClass?->localizedName() }}</td>
                    <td>{{ $s->batch?->localizedName() ?? '-' }}</td>
                    <td>
                        {{ $s->guardian_name }}
                        @if($s->guardian_phone)<div class="small text-muted">{{ $s->guardian_phone }}</div>@endif
                    </td>
                    <td>
                        @if($s->status === 'active')
                            <span class="badge bg-paid">{{ __('Active') }}</span>
                        @else
                            <span class="badge bg-secondary">{{ __('Inactive') }}</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <a href="{{ route('students.show',$s) }}" class="btn btn-sm btn-outline-brand" title="{{ __('View') }}"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('students.edit',$s) }}" class="btn btn-sm btn-outline-brand" title="{{ __('Edit') }}"><i class="bi bi-pencil"></i></a>
                        <a href="{{ route('students.id_card',$s) }}" target="_blank" class="btn btn-sm btn-outline-brand" title="{{ __('ID Card') }}"><i class="bi bi-person-vcard"></i></a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="9" class="text-center text-muted py-3">{{ __('No records found') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $students->links() }}</div>
@endsection
