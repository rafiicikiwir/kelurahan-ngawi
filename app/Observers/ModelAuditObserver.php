<?php

namespace App\Observers;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

/**
 * Mencatat setiap buat/ubah/hapus model inti ke activity_log (FND-05).
 * Terdaftar sekali di AppServiceProvider untuk daftar model di ModelAuditLog::$models.
 */
class ModelAuditObserver
{
    public function created(Model $model): void
    {
        $this->log($model, 'dibuat');
    }

    public function updated(Model $model): void
    {
        $this->log($model, 'diubah');
    }

    public function deleted(Model $model): void
    {
        $this->log($model, 'dihapus');
    }

    public function restored(Model $model): void
    {
        $this->log($model, 'dipulihkan');
    }

    protected function log(Model $model, string $aksi): void
    {
        if (! config('sikel.audit_log', true)) {
            return;
        }

        $properties = $aksi === 'diubah'
            ? ['sebelum' => $model->getOriginal(), 'sesudah' => $model->getAttributes()]
            : ['nilai' => $model->getAttributes()];

        ActivityLog::query()->create([
            'log_name' => $aksi,
            'description' => class_basename($model).' '.$aksi,
            'subject_type' => $model->getMorphClass(),
            'subject_id' => $model->getKey(),
            'causer_type' => Auth::check() ? Auth::user()->getMorphClass() : null,
            'causer_id' => Auth::id(),
            'properties' => $properties + ['ip' => Request::ip()],
        ]);
    }
}
