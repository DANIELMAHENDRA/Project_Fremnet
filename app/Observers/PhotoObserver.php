<?php

namespace App\Observers;

use App\Models\Photo;
use App\Services\ActivityLogService;
use Illuminate\Support\Str;

class PhotoObserver
{
    public function __construct(private ActivityLogService $logService) {}

    /**
     * Otomatis generate slug sebelum foto disimpan.
     */
    public function creating(Photo $photo): void
    {
        if (empty($photo->slug)) {
            $photo->slug = Str::slug($photo->title);
        }
    }

    /**
     * Catat log setelah foto berhasil dibuat.
     */
    public function created(Photo $photo): void
    {
        $this->logService->logUpload($photo);
    }

    /**
     * Catat log setelah foto diupdate.
     */
    public function updating(Photo $photo): void
    {
        // Simpan nilai lama sebelum update dieksekusi
        $photo->_oldValues = $photo->getOriginal();
    }

    public function updated(Photo $photo): void
    {
        $this->logService->logUpdate($photo, $photo->_oldValues ?? []);
    }

    /**
     * Catat log sebelum foto dihapus.
     */
    public function deleting(Photo $photo): void
    {
        $this->logService->logDelete($photo);
    }
}
