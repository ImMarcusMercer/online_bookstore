<?php

use App\Console\Commands\ArchiveAuditLogs;
use App\Console\Commands\CleanPendingOrders;
use App\Console\Commands\CleanupSessions;
use App\Console\Commands\GenerateDailySalesReport;
use App\Console\Commands\PruneOldNotifications;
use App\Console\Commands\RefreshMaterializedViews;
use App\Console\Commands\RotateApplicationLogs;
use App\Models\BackupMonitoring;
use App\Models\User;
use App\Notifications\BackupFailedNotification;
use App\Notifications\BackupSummaryNotification;
use App\Support\ScheduledTaskRecorder;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

$notifyBackupFailure = function (string $message): void {
    foreach (User::admins()->get() as $admin) {
        $admin->notify(new BackupFailedNotification($message));
    }

    Notification::route('mail', config('backup.notifications.mail.to', [config('mail.from.address')]))
        ->notify(new BackupFailedNotification($message));
};

$runBackupTask = function (string $backupType, string $taskName, string $command) use ($notifyBackupFailure): void {
    $task = ScheduledTaskRecorder::start($taskName, $command);
    $monitor = BackupMonitoring::create([
        'status' => 'running',
        'backup_type' => $backupType,
        'storage_disk' => 'local',
        'summary' => $taskName.' started.',
        'started_at' => now(),
    ]);

    try {
        Artisan::call($command);
        $output = trim(Artisan::output());

        $monitor->update([
            'status' => 'completed',
            'summary' => $output !== '' ? $output : $taskName.' completed successfully.',
            'completed_at' => now(),
            'verified_at' => now(),
        ]);

        ScheduledTaskRecorder::finish($task, 'completed', $monitor->summary ?? $taskName.' completed successfully.');
    } catch (\Throwable $exception) {
        $monitor->update([
            'status' => 'failed',
            'summary' => $exception->getMessage(),
            'meta' => ['exception' => $exception->getTraceAsString()],
            'completed_at' => now(),
        ]);

        ScheduledTaskRecorder::finish($task, 'failed', $exception->getMessage());
        $notifyBackupFailure($taskName.' failed: '.$exception->getMessage());
    }
};

$runMaintenanceArtisanTask = function (string $taskName, string $command): void {
    $task = ScheduledTaskRecorder::start($taskName, $command);

    try {
        Artisan::call($command);
        $summary = trim(Artisan::output()) ?: $taskName.' completed successfully.';
        ScheduledTaskRecorder::finish($task, 'completed', $summary);
    } catch (\Throwable $exception) {
        ScheduledTaskRecorder::finish($task, 'failed', $exception->getMessage());
        throw $exception;
    }
};

Schedule::call(fn () => $runBackupTask('scheduled-daily', 'Daily backup', 'backup:run'))
    ->name('scheduled-daily-backup')
    ->dailyAt('02:00')
    ->withoutOverlapping();

Schedule::call(fn () => $runBackupTask('scheduled-weekly-full', 'Weekly full backup', 'backup:run'))
    ->name('scheduled-weekly-full-backup')
    ->sundays()
    ->at('02:30')
    ->withoutOverlapping();

Schedule::call(fn () => $runMaintenanceArtisanTask('Backup cleanup', 'backup:clean'))
    ->name('scheduled-backup-cleanup')
    ->dailyAt('03:00')
    ->withoutOverlapping();

Schedule::call(fn () => $runMaintenanceArtisanTask('Backup health monitor', 'backup:monitor'))
    ->name('scheduled-backup-monitor')
    ->dailyAt('04:00')
    ->withoutOverlapping();

Schedule::command(CleanPendingOrders::class)->hourly()->withoutOverlapping();
Schedule::command(CleanupSessions::class)->daily()->withoutOverlapping();
Schedule::command(RotateApplicationLogs::class)->weekly()->withoutOverlapping();
Schedule::command(GenerateDailySalesReport::class)->dailyAt('06:00')->withoutOverlapping();
Schedule::command(PruneOldNotifications::class)->weekly()->withoutOverlapping();
Schedule::command(ArchiveAuditLogs::class)->monthly()->withoutOverlapping();
Schedule::command(RefreshMaterializedViews::class)->hourly()->withoutOverlapping();

Schedule::call(function () {
    $summary = [
        'completed' => BackupMonitoring::where('status', 'completed')->where('created_at', '>=', now()->subWeek())->count(),
        'failed' => BackupMonitoring::where('status', 'failed')->where('created_at', '>=', now()->subWeek())->count(),
    ];

    foreach (User::admins()->get() as $admin) {
        $admin->notify(new BackupSummaryNotification($summary));
    }

    Notification::route('mail', config('backup.notifications.mail.to', [config('mail.from.address')]))
        ->notify(new BackupSummaryNotification($summary));
})->sundays()->at('08:00');
