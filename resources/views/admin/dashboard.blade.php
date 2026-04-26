{{-- FILE: resources/views/admin/dashboard.blade.php --}}
@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')

{{-- Stat cards --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white rounded-xl border p-4">
        <p class="text-sm text-gray-500">Total Foto</p>
        <p class="text-3xl font-bold text-gray-900 mt-1">{{ number_format($stats['total_photos']) }}</p>
    </div>
    <div class="bg-white rounded-xl border p-4">
        <p class="text-sm text-gray-500">Dipublish</p>
        <p class="text-3xl font-bold text-green-600 mt-1">{{ number_format($stats['published_photos']) }}</p>
    </div>
    <div class="bg-white rounded-xl border p-4">
        <p class="text-sm text-gray-500">Total Views</p>
        <p class="text-3xl font-bold text-blue-600 mt-1">{{ number_format($stats['total_views']) }}</p>
    </div>
    <div class="bg-white rounded-xl border p-4">
        <p class="text-sm text-gray-500">Total Download</p>
        <p class="text-3xl font-bold text-purple-600 mt-1">{{ number_format($stats['total_downloads']) }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    {{-- Foto terbaru --}}
    <div class="bg-white rounded-xl border p-5">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-gray-800">Foto Terbaru</h3>
            <a href="{{ route('admin.photos.index') }}" class="text-blue-600 text-sm hover:underline">Lihat semua</a>
        </div>
        <div class="space-y-3">
            @forelse ($recentPhotos as $photo)
                <div class="flex items-center gap-3">
                    <img src="{{ $photo->thumb_url }}" alt="{{ $photo->title }}"
                         class="w-12 h-10 object-cover rounded-lg bg-gray-100">
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-800 truncate">{{ $photo->title }}</p>
                        <p class="text-xs text-gray-400">{{ $photo->category->name }} · {{ $photo->created_at->diffForHumans() }}</p>
                    </div>
                    <span class="text-xs px-2 py-0.5 rounded-full {{ $photo->is_published ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                        {{ $photo->is_published ? 'Publish' : 'Draft' }}
                    </span>
                </div>
            @empty
                <p class="text-sm text-gray-400">Belum ada foto.</p>
            @endforelse
        </div>
    </div>

    {{-- Log aktivitas --}}
    <div class="bg-white rounded-xl border p-5">
        <h3 class="font-semibold text-gray-800 mb-4">Log Aktivitas Terbaru</h3>
        <div class="space-y-2">
            @forelse ($recentLogs as $log)
                <div class="flex items-start gap-3 text-sm">
                    <span class="mt-0.5 px-2 py-0.5 bg-gray-100 rounded text-xs font-mono text-gray-600">
                        {{ $log->action }}
                    </span>
                    <div>
                        <span class="text-gray-700">{{ $log->admin->name }}</span>
                        <span class="text-gray-400 text-xs ml-2">{{ $log->created_at->diffForHumans() }}</span>
                    </div>
                </div>
            @empty
                <p class="text-sm text-gray-400">Belum ada aktivitas.</p>
            @endforelse
        </div>
    </div>

</div>
@endsection
