<?php

namespace App\Observers;

use App\Models\DataChangeLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

trait LogsChanges
{
    protected function recordChanges(Model $model): void
    {
        $changes = $model->getDirty();
        $original = $model->getOriginal();

        foreach ($changes as $field => $newValue) {
            $oldValue = $original[$field] ?? null;

            DataChangeLog::create([
                'user_id' => Auth::id() ?? ($model->user_id ?? 0),
                'model_type' => $model::class,
                'model_id' => $model->getKey(),
                'field_name' => $field,
                'old_value' => is_scalar($oldValue) || $oldValue === null ? (string) $oldValue : json_encode($oldValue),
                'new_value' => is_scalar($newValue) ? (string) $newValue : json_encode($newValue),
            ]);
        }
    }
}
