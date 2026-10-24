<?php

namespace App\Services;

use App\Models\BackupLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * Database backup written in PHP, because shared hosting often blocks exec() and mysqldump.
 * Output: gzip-compressed SQL in storage/app/private/backups, never inside public/.
 */
class BackupService
{
    public const DIR = 'backups';

    public const KEEP = 14;

    private const SKIP_DATA = ['sessions', 'cache', 'cache_locks', 'jobs', 'job_batches', 'failed_jobs'];

    public function run(): BackupLog
    {
        $file = self::DIR.'/db-'.now()->format('Ymd-His').'.sql.gz';
        $disk = Storage::disk('private');

        try {
            $disk->makeDirectory(self::DIR);
            $handle = gzopen($disk->path($file), 'wb6');
            $tables = collect(DB::select('SHOW TABLES'))->map(fn ($row) => array_values((array) $row)[0]);

            gzwrite($handle, '-- Global Consultancy CRM backup '.now()->toIso8601String()."\nSET FOREIGN_KEY_CHECKS=0;\nSET NAMES utf8mb4;\n\n");
            foreach ($tables as $table) {
                $create = array_values((array) DB::selectOne("SHOW CREATE TABLE `{$table}`"))[1];
                gzwrite($handle, "DROP TABLE IF EXISTS `{$table}`;\n{$create};\n\n");
                if (in_array($table, self::SKIP_DATA, true)) {
                    continue;
                }
                DB::table($table)->orderByRaw('1')->chunk(500, function ($rows) use ($handle, $table) {
                    $values = $rows->map(fn ($row) => '('.collect((array) $row)->map(fn ($v) => $v === null ? 'NULL' : DB::getPdo()->quote((string) $v))->join(',').')');
                    $columns = collect(array_keys((array) $rows->first()))->map(fn ($c) => "`{$c}`")->join(',');
                    gzwrite($handle, "INSERT INTO `{$table}` ({$columns}) VALUES\n".$values->join(",\n").";\n");
                });
                gzwrite($handle, "\n");
            }
            gzwrite($handle, "SET FOREIGN_KEY_CHECKS=1;\n");
            gzclose($handle);

            $log = BackupLog::create(['file' => $file, 'size_bytes' => $disk->size($file), 'tables' => $tables->count(), 'status' => 'ok']);
        } catch (Throwable $e) {
            if (isset($handle) && is_resource($handle)) {
                gzclose($handle);
            }
            $disk->delete($file);
            $log = BackupLog::create(['file' => $file, 'status' => 'failed', 'error' => substr($e->getMessage(), 0, 500)]);
        }

        $this->prune();

        return $log;
    }

    /** Keeps the newest KEEP successful backups and deletes older files. */
    public function prune(): void
    {
        BackupLog::where('status', 'ok')->orderByDesc('id')->skip(self::KEEP)->take(PHP_INT_MAX)->get()
            ->each(function (BackupLog $log) {
                Storage::disk('private')->delete($log->file);
                $log->delete();
            });
    }
}
