<?php

namespace App\Console\Commands;

use App\Support\ScheduledTaskRecorder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CleanupSessions extends Command
{
    protected $signature = 'session:cleanup';
    protected $description = 'Delete expired sessions from the database session table';

    public function handle(): int
    {
        $task = ScheduledTaskRecorder::start('Session cleanup', $this->signature);

        $cutoff = now()->subMinutes((int) config('session.lifetime', 120))->timestamp;
        $deleted = DB::table('sessions')->where('last_activity', '<', $cutoff)->delete();

        $summary = "Deleted {$deleted} expired sessions.";
        ScheduledTaskRecorder::finish($task, 'completed', $summary, ['deleted' => $deleted]);
        $this->info($summary);

        return self::SUCCESS;
    }
}
