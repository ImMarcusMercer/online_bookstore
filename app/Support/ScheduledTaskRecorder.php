<?php

namespace App\Support;

use App\Models\ScheduledTask;

class ScheduledTaskRecorder
{
    public static function start(string $taskName, string $command, array $meta = []): ScheduledTask
    {
        return ScheduledTask::create([
            'task_name' => $taskName,
            'command' => $command,
            'status' => 'running',
            'meta' => $meta,
            'started_at' => now(),
        ]);
    }

    public static function finish(ScheduledTask $task, string $status, string $summary, array $meta = []): void
    {
        $task->update([
            'status' => $status,
            'summary' => $summary,
            'meta' => array_merge($task->meta ?? [], $meta),
            'finished_at' => now(),
        ]);
    }
}
