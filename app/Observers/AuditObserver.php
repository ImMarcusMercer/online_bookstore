<?php

namespace App\Observers;

use App\Support\AuditLogger;
use Illuminate\Database\Eloquent\Model;

class AuditObserver
{
    public function created(Model $model): void
    {
        AuditLogger::forModel($model, 'created', [], $model->getAttributes());
    }

    public function updated(Model $model): void
    {
        $dirtyKeys = array_keys($model->getChanges());
        $oldValues = [];
        $newValues = [];

        foreach ($dirtyKeys as $key) {
            $oldValues[$key] = $model->getOriginal($key);
            $newValues[$key] = $model->getAttribute($key);
        }

        if ($oldValues !== [] || $newValues !== []) {
            AuditLogger::forModel($model, 'updated', $oldValues, $newValues);
        }
    }

    public function deleted(Model $model): void
    {
        AuditLogger::forModel($model, 'deleted', $model->getOriginal(), []);
    }
}
