<?php

namespace App\Console\Commands;

use App\Support\ScheduledTaskRecorder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class PruneOldNotifications extends Command
{
    protected $signature = 'notification:prune';
    protected $description = 'Delete notification records older than 90 days';

    public function handle(): int
    {
        $task = ScheduledTaskRecorder::start('Notification pruning', $this->signature);
        $deleted = DB::table('notifications')->where('created_at', '<', now()->subDays(90))->delete();
        $summary = "Deleted {$deleted} notification records.";
        ScheduledTaskRecorder::finish($task, 'completed', $summary, ['deleted' => $deleted]);
        $this->info($summary);

        return self::SUCCESS;
    }
}
