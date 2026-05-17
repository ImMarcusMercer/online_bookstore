<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\BackupMonitoring;
use App\Models\ExportLog;
use App\Models\ImportLog;
use App\Models\ScheduledTask;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ActivitySixSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::admins()->first();

        if (! $admin) {
            return;
        }

        ImportLog::firstOrCreate([
            'filename' => 'sample_books.xlsx',
            'type' => 'books',
        ], [
            'user_id' => $admin->id,
            'disk' => 'local',
            'path' => 'imports/sample_books.xlsx',
            'status' => 'completed',
            'duplicate_strategy' => 'skip',
            'rows_processed' => 100,
            'rows_succeeded' => 98,
            'rows_failed' => 2,
            'failure_report' => [['row' => 5, 'message' => 'Duplicate ISBN']],
            'started_at' => now()->subDays(2),
            'completed_at' => now()->subDays(2),
        ]);

        ExportLog::firstOrCreate([
            'filename' => 'books_export_seed.csv',
            'type' => 'books',
        ], [
            'user_id' => $admin->id,
            'format' => 'csv',
            'status' => 'completed',
            'filters' => ['stock_status' => 'in_stock'],
            'download_disk' => 'local',
            'download_path' => 'exports/books_export_seed.csv',
            'started_at' => now()->subDay(),
            'completed_at' => now()->subDay(),
        ]);

        BackupMonitoring::firstOrCreate([
            'summary' => 'Seeded sample backup result.',
        ], [
            'status' => 'completed',
            'backup_type' => 'scheduled-daily',
            'storage_disk' => 'local',
            'started_at' => now()->subDay(),
            'completed_at' => now()->subDay(),
            'verified_at' => now()->subDay(),
        ]);

        ScheduledTask::firstOrCreate([
            'command' => 'report:generate-daily',
            'started_at' => now()->subDay()->startOfHour(),
        ], [
            'task_name' => 'Daily sales report',
            'status' => 'completed',
            'summary' => 'Seeded scheduled task example.',
            'finished_at' => now()->subDay()->startOfHour()->addMinutes(2),
        ]);

        AuditLog::firstOrCreate([
            'checksum' => hash('sha256', 'seeded-audit-log'),
        ], [
            'uuid' => (string) Str::uuid(),
            'user_id' => $admin->id,
            'event' => 'seeded_example',
            'auditable_type' => User::class,
            'auditable_id' => (string) $admin->id,
            'old_values' => ['role' => 'customer'],
            'new_values' => ['role' => 'admin'],
            'metadata' => ['source' => 'ActivitySixSeeder'],
        ]);
    }
}
