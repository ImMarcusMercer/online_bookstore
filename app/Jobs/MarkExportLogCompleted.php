<?php

namespace App\Jobs;

use App\Models\ExportLog;
use App\Support\AuditLogger;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class MarkExportLogCompleted implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public int $exportLogId,
        public string $disk,
        public string $path,
    ) {
    }

    public function handle(): void
    {
        $exportLog = ExportLog::find($this->exportLogId);

        if (! $exportLog) {
            return;
        }

        $exportLog->update([
            'status' => Storage::disk($this->disk)->exists($this->path) ? 'completed' : 'failed',
            'download_disk' => $this->disk,
            'download_path' => $this->path,
            'completed_at' => now(),
            'meta' => array_merge($exportLog->meta ?? [], [
                'queued_export_finalized_at' => now()->toIso8601String(),
            ]),
        ]);

        AuditLogger::custom('queued_export_finalized', [
            'new_values' => [
                'export_log_id' => $exportLog->id,
                'filename' => $exportLog->filename,
                'status' => $exportLog->status,
            ],
        ], ExportLog::class, $exportLog->id);
    }

    public function failed(\Throwable $exception): void
    {
        $exportLog = ExportLog::find($this->exportLogId);

        if (! $exportLog) {
            return;
        }

        $exportLog->update([
            'status' => 'failed',
            'completed_at' => now(),
            'meta' => array_merge($exportLog->meta ?? [], [
                'queued_export_error' => $exception->getMessage(),
            ]),
        ]);
    }
}
