<?php

namespace App\Services;

use App\Models\Photo;
use App\Models\Tag;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;

class PhotoUploadService
{
    public function __construct(
        private ImageProcessingService $imageService
    ) {}

    /**
     * Upload foto baru: simpan file, buat thumbnail, simpan ke DB.
     */
    public function upload(UploadedFile $file, array $data, int $adminId): Photo
    {
        return DB::transaction(function () use ($file, $data, $adminId) {

            // Ambil dimensi gambar asli
            [$width, $height] = getimagesize($file->getRealPath());

            // Proses & simpan semua versi gambar
            $paths = $this->imageService->process($file, 'uploads');

            // Simpan record foto ke database
            $photo = Photo::create([
                'category_id'   => $data['category_id'],
                'admin_id'      => $adminId,
                'title'         => $data['title'],
                'slug'          => $this->generateSlug($data['title']),
                'description'   => $data['description'] ?? null,
                'file_path'     => $paths['original'],
                'thumb_path'    => $paths['thumb'],
                'medium_path'   => $paths['medium'],
                'original_name' => $file->getClientOriginalName(),
                'file_size'     => $file->getSize(),
                'mime_type'     => $file->getMimeType(),
                'width'         => $width,
                'height'        => $height,
                'is_published'  => $data['is_published'] ?? false,
            ]);

            // Attach tags jika ada
            if (!empty($data['tags'])) {
                $tagIds = $this->resolveTagIds($data['tags']);
                $photo->tags()->sync($tagIds);
            }

            return $photo;
        });
    }

    /**
     * Update foto yang sudah ada (ganti file opsional).
     */
    public function update(Photo $photo, array $data, ?UploadedFile $newFile = null): Photo
    {
        return DB::transaction(function () use ($photo, $data, $newFile) {

            if ($newFile) {
                // Hapus file lama
                $this->imageService->deleteAll(
                    $photo->file_path,
                    $photo->thumb_path,
                    $photo->medium_path
                );

                [$width, $height] = getimagesize($newFile->getRealPath());
                $paths = $this->imageService->process($newFile, 'uploads');

                $data = array_merge($data, [
                    'file_path'     => $paths['original'],
                    'thumb_path'    => $paths['thumb'],
                    'medium_path'   => $paths['medium'],
                    'original_name' => $newFile->getClientOriginalName(),
                    'file_size'     => $newFile->getSize(),
                    'mime_type'     => $newFile->getMimeType(),
                    'width'         => $width,
                    'height'        => $height,
                ]);
            }

            $photo->update($data);

            if (isset($data['tags'])) {
                $tagIds = $this->resolveTagIds($data['tags']);
                $photo->tags()->sync($tagIds);
            }

            return $photo->fresh();
        });
    }

    /**
     * Hapus foto beserta semua file-nya.
     */
    public function delete(Photo $photo): void
    {
        DB::transaction(function () use ($photo) {
            $this->imageService->deleteAll(
                $photo->file_path,
                $photo->thumb_path,
                $photo->medium_path
            );
            $photo->tags()->detach();
            $photo->delete();
        });
    }

    /**
     * Buat slug unik dari judul foto.
     */
    private function generateSlug(string $title): string
    {
        $slug = Str::slug($title);
        $count = Photo::where('slug', 'LIKE', "{$slug}%")->count();
        return $count > 0 ? "{$slug}-{$count}" : $slug;
    }

    /**
     * Resolve array nama tag menjadi array ID (buat jika belum ada).
     */
    private function resolveTagIds(array $tagNames): array
    {
        return collect($tagNames)->map(function (string $name) {
            return Tag::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            )->id;
        })->toArray();
    }
}
