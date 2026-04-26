<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
    /**
     * GET /api/categories
     * Semua kategori beserta jumlah foto yang sudah dipublish.
     */
    public function index(): JsonResponse
    {
        $categories = Category::withCount(['photos' => fn ($q) => $q->where('is_published', true)])
            ->having('photos_count', '>', 0)
            ->orderBy('name')
            ->get()
            ->map(fn ($cat) => [
                'id'          => $cat->id,
                'name'        => $cat->name,
                'slug'        => $cat->slug,
                'description' => $cat->description,
                'photo_count' => $cat->photos_count,
            ]);

        return response()->json(['data' => $categories]);
    }
}
