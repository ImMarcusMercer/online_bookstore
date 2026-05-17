<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BackupMonitoring;
use App\Support\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class BackupController extends Controller
{
    public function index(): View
    {
        return view('admin.backups.index', [
            'backups' => Schema::hasTable('backup_monitoring')
                ? BackupMonitoring::latest()->paginate(12)
                : new LengthAwarePaginator([], 0, 12, LengthAwarePaginator::resolveCurrentPage(), [
                    'path' => LengthAwarePaginator::resolveCurrentPath(),
                    'pageName' => 'page',
                ]),
        ]);
    }

    public function run(): RedirectResponse
    {
        if (! Schema::hasTable('backup_monitoring')) {
            return back()->with('error', 'Backup monitoring table is missing. Run migrations first.');
        }

        $monitor = BackupMonitoring::create([
            'status' => 'running',
            'backup_type' => 'manual',
            'storage_disk' => 'local',
            'summary' => 'Manual backup requested from admin dashboard.',
            'started_at' => now(),
        ]);

        try {
            Artisan::call('backup:run');
            $output = trim(Artisan::output());

            $latestBackup = $this->latestLocalBackupFile();

            $monitor->update([
                'status' => 'completed',
                'summary' => $output !== '' ? $output : 'Backup completed successfully.',
                'file_path' => $latestBackup['path'] ?? null,
                'file_size' => $latestBackup['size'] ?? null,
                'completed_at' => now(),
                'verified_at' => now(),
            ]);

            AuditLogger::custom('manual_backup_completed', [
                'new_values' => ['backup_monitoring_id' => $monitor->id],
            ], BackupMonitoring::class, $monitor->id);

            return back()->with('success', 'Manual backup completed successfully.');
        } catch (Throwable $exception) {
            $monitor->update([
                'status' => 'failed',
                'summary' => $exception->getMessage(),
                'meta' => ['exception' => $exception->getTraceAsString()],
                'completed_at' => now(),
            ]);

            AuditLogger::custom('manual_backup_failed', [
                'new_values' => ['backup_monitoring_id' => $monitor->id, 'error' => $exception->getMessage()],
            ], BackupMonitoring::class, $monitor->id);

            return back()->with('error', 'Manual backup failed: '.$exception->getMessage());
        }
    }

    protected function latestLocalBackupFile(): ?array
    {
        $disk = Storage::disk('local');
        $files = collect($disk->allFiles())
            ->filter(fn (string $path) => str_ends_with($path, '.zip'))
            ->sortByDesc(fn (string $path) => $disk->lastModified($path));

        $path = $files->first();

        if (! $path) {
            return null;
        }

        return [
            'path' => $path,
            'size' => $disk->size($path),
        ];
    }

}
