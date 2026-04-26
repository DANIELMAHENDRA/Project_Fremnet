<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class ActivityLogService
{
    /**
     * Catat aktivitas admin secara umum.
     */
    public function log(
        string $action,
        ?Model $model = null,
        array $oldValues = [],
        array $newValues = []
    ): void {
        $adminId = Auth::guard('admin')->id();

        if (!$adminId) return;

        ActivityLog::create([
            'admin_id'   => $adminId,
            'action'     => $action,
            'model_type' => $model ? get_class($model) : null,
            'model_id'   => $model?->getKey(),
            'old_values' => empty($oldValues) ? null : $oldValues,
            'new_values' => empty($newValues) ? null : $newValues,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }

    // ─── Helper shortcut per aksi ─────────────────────────────────────

    public function logUpload(Model $model): void
    {
        $this->log('upload', $model, [], $model->toArray());
    }

    public function logUpdate(Model $model, array $oldValues): void
    {
        $this->log('update', $model, $oldValues, $model->toArray());
    }

    public function logDelete(Model $model): void
    {
        $this->log('delete', $model, $model->toArray());
    }

    public function logLogin(): void
    {
        $this->log('login');
    }

    public function logLogout(): void
    {
        $this->log('logout');
    }
}
