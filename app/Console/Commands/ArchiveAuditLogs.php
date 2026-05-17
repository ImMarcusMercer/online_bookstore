<?php

namespace App\Console\Commands;

use App\Models\AuditLog;
use App\Support\ScheduledTaskRecorder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class ArchiveAuditLogs extends Command
{
    protected $signature = 'audit:archive';
    protected $description = 'Archive audit logs older than one year to storage';

    public function handle(): int
    {
        $task = ScheduledTaskRecorder::start('Audit archive', $this->signature);
        $disk = config('audit.archive_disk', 'local');

        $logs = AuditLog::query()
            ->where('created_at', '<', now()->subYear())
            ->where('is_archived', false)
            ->get();

        if ($logs->isEmpty()) {
            ScheduledTaskRecorder::finish($task, 'completed', 'No audit logs needed archiving.');
            return self::SUCCESS;
        }

        $filename = 'audit-archives/audit_logs_'.now()->format('Ymd_His').'.json';
        Storage::disk($disk)->put($filename, json_encode($logs->toArray(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        AuditLog::query()
            ->whereIn('id', $logs->pluck('id'))
            ->update([
                'is_archived' => true,
                'archived_at' => now(),
            ]);

        $summary = 'Archived '.$logs->count().' audit log entries.';
        ScheduledTaskRecorder::finish($task, 'completed', $summary, ['disk' => $disk, 'file' => $filename]);
        $this->info($summary);

        return self::SUCCESS;
    }
}
