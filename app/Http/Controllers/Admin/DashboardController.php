<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Photo;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_photos'     => Photo::count(),
            'published_photos' => Photo::where('is_published', true)->count(),
            'total_categories' => Category::count(),
            'total_views'      => Photo::sum('views_count'),
            'total_downloads'  => Photo::sum('downloads_count'),
        ];

        $recentPhotos = Photo::with('category')
            ->latest()
            ->take(5)
            ->get();

        $recentLogs = ActivityLog::with('admin')
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentPhotos', 'recentLogs'));
    }
}
