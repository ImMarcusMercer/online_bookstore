<?php

namespace App\Models\Concerns;

trait Shardable
{
    public function getShardConnection(int $shardCount = 4): string
    {
        $id = (int) ($this->getKey() ?: 0);
        $shardId = $shardCount > 0 ? $id % $shardCount : 0;

        return "mysql_shard_{$shardId}";
    }
}
