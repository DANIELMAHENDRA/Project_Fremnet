<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePhotoRequest;
use App\Models\Category;
use App\Models\Photo;
use App\Services\PhotoUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PhotoController extends Controller
{
    public function __construct(private PhotoUploadService $uploadService) {}

    // Daftar semua foto
    public function index(Request $request)
    {
        $photos = Photo::with(['category', 'admin'])
            ->when($request->search, fn ($q, $s) => $q->where('title', 'LIKE', "%{$s}%"))
            ->when($request->category, fn ($q, $c) => $q->where('category_id', $c))
            ->when($request->status !== null, fn ($q) => $q->where('is_published', $request->status))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $categories = Category::all();

        return view('admin.photos.index', compact('photos', 'categories'));
    }

    // Form tambah foto
    public function create()
    {
        $categories = Category::all();
        return view('admin.photos.create', compact('categories'));
    }

    // Simpan foto baru
    public function store(StorePhotoRequest $request)
    {
        $photo = $this->uploadService->upload(
            $request->file('photo'),
            $request->validated(),
            Auth::guard('admin')->id()
        );

        return redirect()->route('admin.photos.index')
            ->with('success', "Foto \"{$photo->title}\" berhasil diupload.");
    }

    // Form edit foto
    public function edit(Photo $photo)
    {
        $categories = Category::all();
        return view('admin.photos.edit', compact('photo', 'categories'));
    }

    // Update foto
    public function update(StorePhotoRequest $request, Photo $photo)
    {
        $oldValues = $photo->only(['title', 'category_id', 'is_published']);

        $this->uploadService->update(
            $photo,
            $request->validated(),
            $request->hasFile('photo') ? $request->file('photo') : null
        );

        return redirect()->route('admin.photos.index')
            ->with('success', 'Foto berhasil diperbarui.');
    }

    // Hapus foto
    public function destroy(Photo $photo)
    {
        $title = $photo->title;
        $this->uploadService->delete($photo);

        return redirect()->route('admin.photos.index')
            ->with('success', "Foto \"{$title}\" berhasil dihapus.");
    }

    // Toggle publish/unpublish
    public function togglePublish(Photo $photo)
    {
        $photo->update(['is_published' => !$photo->is_published]);
        $status = $photo->is_published ? 'dipublish' : 'disembunyikan';

        return back()->with('success', "Foto berhasil {$status}.");
    }
}
