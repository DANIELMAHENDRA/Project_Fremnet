<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Photo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PhotoController extends Controller
{
    /**
     * GET /api/photos
     * Daftar foto yang sudah dipublish (publik, tanpa login).
     */
    public function index(Request $request): JsonResponse
    {
        $photos = Photo::with(['category', 'tags'])
            ->published()
            ->when($request->category, fn ($q, $c) => $q->whereHas('category', fn ($q) => $q->where('slug', $c)))
            ->when($request->tag, fn ($q, $t) => $q->whereHas('tags', fn ($q) => $q->where('slug', $t)))
            ->when($request->search, fn ($q, $s) => $q->where('title', 'LIKE', "%{$s}%"))
            ->latest()
            ->paginate($request->integer('per_page', 24))
            ->withQueryString();

        return response()->json([
            'data' => $photos->map(fn ($photo) => $this->formatPhoto($photo)),
            'meta' => [
                'current_page' => $photos->currentPage(),
                'last_page'    => $photos->lastPage(),
                'total'        => $photos->total(),
                'per_page'     => $photos->perPage(),
            ],
        ]);
    }

    /**
     * GET /api/photos/{slug}
     * Detail satu foto — sekaligus tambah view count.
     */
    public function show(string $slug): JsonResponse
    {
        $photo = Photo::with(['category', 'tags', 'admin:id,name'])
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $photo->incrementViews();

        return response()->json([
            'data' => $this->formatPhoto($photo, detailed: true),
        ]);
    }

    /**
     * GET /api/photos/{slug}/download
     * Hitung download dan kembalikan URL foto original.
     */
    public function download(string $slug): JsonResponse
    {
        $photo = Photo::published()->where('slug', $slug)->firstOrFail();
        $photo->incrementDownloads();

        return response()->json([
            'download_url' => $photo->original_url,
            'filename'     => $photo->original_name,
        ]);
    }

    // ─── Format response foto ─────────────────────────────────────────

    private function formatPhoto(Photo $photo, bool $detailed = false): array
    {
        $base = [
            'id'          => $photo->id,
            'title'       => $photo->title,
            'slug'        => $photo->slug,
            'thumb_url'   => $photo->thumb_url,
            'medium_url'  => $photo->medium_url,
            'width'       => $photo->width,
            'height'      => $photo->height,
            'category'    => ['id' => $photo->category->id, 'name' => $photo->category->name],
            'tags'        => $photo->tags->pluck('name'),
            'views'       => $photo->views_count,
            'downloads'   => $photo->downloads_count,
            'uploaded_at' => $photo->created_at->toDateString(),
        ];

        if ($detailed) {
            $base['description']   = $photo->description;
            $base['original_url']  = $photo->original_url;
            $base['file_size']     = $photo->file_size_formatted;
            $base['mime_type']     = $photo->mime_type;
        }

        return $base;
    }
}
