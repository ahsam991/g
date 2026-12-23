<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BackupLog;
use App\Services\AuditTrail;
use App\Services\BackupService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BackupController extends Controller
{
    public function index(): View
    {
        $this->authorize('backup.manage');

        return view('admin.backups', ['backups' => BackupLog::latest('id')->limit(30)->get(), 'keep' => BackupService::KEEP]);
    }

    public function store(BackupService $backups): RedirectResponse
    {
        $this->authorize('backup.manage');
        $log = $backups->run();

        return back()->with('status', $log->status === 'ok' ? 'Backup created.' : 'Backup failed: '.$log->error);
    }

    public function download(Request $request, BackupLog $backup, AuditTrail $audit): StreamedResponse
    {
        $this->authorize('backup.manage');
        abort_unless($backup->status === 'ok' && Storage::disk('private')->exists($backup->file), 404);

        $audit->record('backup.downloaded', $backup, ['file' => basename($backup->file), 'by' => $request->user()->id]);

        return Storage::disk('private')->download($backup->file, basename($backup->file));
    }
}
