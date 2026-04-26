<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;

class ImageProcessingService
{
    // Ukuran thumbnail dan medium (pixel)
    const THUMB_WIDTH  = 400;
    const THUMB_HEIGHT = 300;
    const MEDIUM_WIDTH = 1280;

    /**
     * Proses foto: simpan original, buat thumbnail & medium.
     * Mengembalikan array path ketiga versi.
     */
    public function process(UploadedFile $file, string $folder): array
    {
        $filename  = $this->generateFilename($file);
        $basePath  = "photos/{$folder}";

        // Simpan foto original (HD penuh)
        $originalPath = $file->storeAs("{$basePath}/original", $filename, 'public');

        // Buat thumbnail kecil
        $thumbPath = $this->makeResized(
            $file,
            "{$basePath}/thumbnails/{$filename}",
            self::THUMB_WIDTH,
            self::THUMB_HEIGHT,
            crop: true
        );

        // Buat versi medium
        $mediumPath = $this->makeResized(
            $file,
            "{$basePath}/medium/{$filename}",
            self::MEDIUM_WIDTH,
            null,
            crop: false
        );

        return [
            'original' => $originalPath,
            'thumb'    => $thumbPath,
            'medium'   => $mediumPath,
        ];
    }

    /**
     * Resize gambar dan simpan ke storage.
     */
    private function makeResized(
        UploadedFile $file,
        string $path,
        int $width,
        ?int $height,
        bool $crop
    ): string {
        $image = Image::read($file->getRealPath());

        if ($crop && $height) {
            $image->cover($width, $height);
        } else {
            $image->scaleDown($width);
        }

        $encoded = $image->toJpeg(quality: 85);
        Storage::disk('public')->put($path, $encoded);

        return $path;
    }

    /**
     * Hapus semua versi foto dari storage.
     */
    public function deleteAll(string $original, string $thumb, string $medium): void
    {
        foreach ([$original, $thumb, $medium] as $path) {
            if ($path && Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        }
    }

    /**
     * Buat nama file unik berbasis timestamp + random.
     */
    private function generateFilename(UploadedFile $file): string
    {
        $ext = $file->getClientOriginalExtension();
        return now()->format('Ymd_His') . '_' . str()->random(8) . '.' . $ext;
    }
}
