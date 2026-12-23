<?php

namespace App\Console\Commands;

use App\Services\BackupService;
use Illuminate\Console\Command;

class RunBackup extends Command
{
    protected $signature = 'backup:run';

    protected $description = 'Back up the database to private storage and keep the newest '.BackupService::KEEP;

    public function handle(BackupService $backups): int
    {
        $log = $backups->run();

        if ($log->status !== 'ok') {
            $this->error('Backup failed: '.$log->error);

            return self::FAILURE;
        }

        $this->info("Backup saved: {$log->file} ({$log->tables} tables, ".number_format($log->size_bytes / 1024, 1).' KB)');

        return self::SUCCESS;
    }
}
