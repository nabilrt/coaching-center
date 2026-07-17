<?php

namespace App\Http\Controllers;

use App\Models\Backup;
use App\Services\BackupService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\View\View;

class BackupController extends Controller
{
    public function index(): View
    {
        $backups = Backup::with('creator')->latest()->paginate(20);

        return view('backups.index', compact('backups'));
    }

    public function store(BackupService $service): RedirectResponse
    {
        try {
            $backup = $service->create('manual');

            return back()->with('success', __('Backup created: ').$backup->filename);
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function download(Backup $backup): StreamedResponse|RedirectResponse
    {
        if (! Storage::disk($backup->disk)->exists($backup->path)) {
            return back()->with('error', __('Backup file is missing.'));
        }

        return Storage::disk($backup->disk)->download($backup->path, $backup->filename);
    }

    public function restore(Backup $backup, BackupService $service): RedirectResponse
    {
        try {
            $service->restoreFromFile(Storage::disk($backup->disk)->path($backup->path));

            return back()->with('success', __('Database restored from :file', ['file' => $backup->filename]));
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /** Restore from an uploaded .sql file. */
    public function restoreUpload(Request $request, BackupService $service): RedirectResponse
    {
        $request->validate([
            'sql_file' => ['required', 'file', 'max:51200'],
        ]);

        try {
            $path = $request->file('sql_file')->getRealPath();
            $service->restoreFromFile($path);

            return back()->with('success', __('Database restored from uploaded file.'));
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function destroy(Backup $backup): RedirectResponse
    {
        Storage::disk($backup->disk)->delete($backup->path);
        $backup->delete();

        return back()->with('success', __('Backup deleted.'));
    }
}
