@extends('layouts.app')
@section('title', __('Backup & Restore'))

@section('content')
<div class="page-head">
    <h2><i class="bi bi-database"></i> {{ __('Backup & Restore') }} <span class="count-badge">{{ $backups->total() }}</span></h2>
    <div class="spacer"></div>
    <form method="POST" action="{{ route('backups.store') }}" class="d-inline">
        @csrf
        <button class="btn btn-brand btn-sm"><i class="bi bi-plus-lg"></i> {{ __('Create Backup') }}</button>
    </form>
</div>

<div class="alert alert-warning">
    <i class="bi bi-exclamation-triangle"></i> {{ __('Restoring a backup overwrites all current data. This cannot be undone.') }}
</div>

<div class="card mb-3">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>{{ __('Filename') }}</th>
                    <th>{{ __('Size') }}</th>
                    <th>{{ __('Type') }}</th>
                    <th>{{ __('Created') }}</th>
                    <th>{{ __('By') }}</th>
                    <th class="text-end">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody>
            @forelse($backups as $b)
                <tr>
                    <td>{{ $b->filename }}</td>
                    <td>{{ $b->humanSize() }}</td>
                    <td><span class="badge badge-soft">{{ $b->type }}</span></td>
                    <td>{{ $b->created_at?->format('d M Y h:i A') }}</td>
                    <td>{{ $b->creator?->name ?? __('System') }}</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('backups.download',$b) }}" class="btn btn-sm btn-outline-brand" title="{{ __('Download') }}"><i class="bi bi-download"></i></a>
                        <form method="POST" action="{{ route('backups.restore',$b) }}" class="d-inline" onsubmit="return confirm('{{ __('Are you sure?') }}')">
                            @csrf
                            <button class="btn btn-sm btn-outline-brand" title="{{ __('Restore') }}"><i class="bi bi-arrow-counterclockwise"></i></button>
                        </form>
                        <form method="POST" action="{{ route('backups.destroy',$b) }}" class="d-inline" onsubmit="return confirm('{{ __('Are you sure?') }}')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" title="{{ __('Delete') }}"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-3">{{ __('No records found') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header">{{ __('Restore from uploaded file') }}</div>
    <div class="card-body">
        <form method="POST" action="{{ route('backups.restore_upload') }}" enctype="multipart/form-data" onsubmit="return confirm('{{ __('Are you sure?') }}')">
            @csrf
            <div class="row g-2 align-items-end">
                <div class="col-md-8">
                    <label class="form-label">{{ __('SQL File') }}</label>
                    <input type="file" name="sql_file" accept=".sql" class="form-control @error('sql_file') is-invalid @enderror">
                    @error('sql_file')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-brand"><i class="bi bi-arrow-counterclockwise"></i> {{ __('Restore') }}</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="mt-3">{{ $backups->links() }}</div>
@endsection
