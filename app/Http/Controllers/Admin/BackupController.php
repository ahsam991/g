<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BackupLog;
use App\Services\BackupService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BackupController extends Controller
{
    public function index(): View
    {
        $this->authorize('settings.manage');

        return view('admin.backups', ['backups' => BackupLog::latest('id')->limit(30)->get(), 'keep' => BackupService::KEEP]);
    }

    public function store(BackupService $backups): RedirectResponse
    {
        $this->authorize('settings.manage');
        $log = $backups->run();

        return back()->with('status', $log->status === 'ok' ? 'Backup created.' : 'Backup failed: '.$log->error);
    }

    public function download(BackupLog $backup): StreamedResponse
    {
        $this->authorize('settings.manage');
        abort_unless($backup->status === 'ok' && Storage::disk('private')->exists($backup->file), 404);

        return Storage::disk('private')->download($backup->file, basename($backup->file));
    }
}
