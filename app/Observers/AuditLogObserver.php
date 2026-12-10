<?php

namespace App\Observers;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AuditLogObserver
{
    public function created(Model $model): void
    {
        $this->record($model, 'CREATE', 'Data baru berhasil ditambahkan.');
    }

    public function updated(Model $model): void
    {
        $changes = array_diff(
            array_keys($model->getChanges()),
            ['updated_at']
        );

        $this->record(
            $model,
            'UPDATE',
            'Data diperbarui. Kolom: ' . implode(', ', $changes)
        );
    }

    public function deleted(Model $model): void
    {
        $this->record($model, 'DELETE', 'Data berhasil dihapus.');
    }

    private function record(Model $model, string $action, string $description): void
    {
        $user = Auth::user();

        AuditLog::create([
            'user_id' => $user?->id,
            'user_name' => $user?->name ?? 'Pengunjung',
            'role' => $user?->role ?? 'publik',
            'action' => $action,
            'module' => class_basename($model),
            'record_id' => $model->getKey(),
            'description' => $description,
            'ip_address' => request()->ip(),
        ]);
    }
}