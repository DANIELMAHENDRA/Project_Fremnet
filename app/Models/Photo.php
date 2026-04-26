<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;

class Photo extends Model
{
    protected $fillable = [
        'category_id',
        'admin_id',
        'title',
        'slug',
        'description',
        'file_path',
        'thumb_path',
        'medium_path',
        'original_name',
        'file_size',
        'mime_type',
        'width',
        'height',
        'is_published',
        'views_count',
        'downloads_count',
    ];

    protected $casts = [
        'is_published'     => 'boolean',
        'views_count'      => 'integer',
        'downloads_count'  => 'integer',
        'file_size'        => 'integer',
        'width'            => 'integer',
        'height'           => 'integer',
    ];

    // ─── Relasi ──────────────────────────────────────────────────────

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'photo_tags');
    }

    // ─── Scopes (filter query) ────────────────────────────────────────

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeLatest(Builder $query): Builder
    {
        return $query->orderBy('created_at', 'desc');
    }

    // ─── Accessor (URL otomatis) ──────────────────────────────────────

    public function getOriginalUrlAttribute(): string
    {
        return Storage::url($this->file_path);
    }

    public function getThumbUrlAttribute(): string
    {
        return Storage::url($this->thumb_path);
    }

    public function getMediumUrlAttribute(): string
    {
        return Storage::url($this->medium_path);
    }

    public function getFileSizeFormattedAttribute(): string
    {
        $bytes = $this->file_size;
        if ($bytes >= 1048576) {
            return round($bytes / 1048576, 2) . ' MB';
        }
        return round($bytes / 1024, 2) . ' KB';
    }

    // ─── Helper ──────────────────────────────────────────────────────

    public function incrementViews(): void
    {
        $this->increment('views_count');
    }

    public function incrementDownloads(): void
    {
        $this->increment('downloads_count');
    }
}
