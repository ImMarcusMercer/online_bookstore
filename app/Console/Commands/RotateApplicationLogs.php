<?php

namespace App\Console\Commands;

use App\Support\ScheduledTaskRecorder;
use Illuminate\Console\Command;

class RotateApplicationLogs extends Command
{
    protected $signature = 'log:rotate';
    protected $description = 'Archive and compress older Laravel logs';

    public function handle(): int
    {
        $task = ScheduledTaskRecorder::start('Log rotation', $this->signature);
        $logPath = storage_path('logs');

        if (! is_dir($logPath)) {
            ScheduledTaskRecorder::finish($task, 'completed', 'No log directory found.');
            return self::SUCCESS;
        }

        $rotated = 0;
        foreach (glob($logPath.'/*.log') ?: [] as $file) {
            if (filemtime($file) >= now()->subDays(7)->timestamp) {
                continue;
            }

            $gzPath = $file.'.gz';
            $gz = gzopen($gzPath, 'wb9');
            if ($gz === false) {
                continue;
            }

            gzwrite($gz, (string) file_get_contents($file));
            gzclose($gz);
            unlink($file);
            $rotated++;
        }

        $summary = "Compressed {$rotated} log files.";
        ScheduledTaskRecorder::finish($task, 'completed', $summary, ['rotated' => $rotated]);
        $this->info($summary);

        return self::SUCCESS;
    }
}
