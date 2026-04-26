<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
    ];

    // ─── Relasi ──────────────────────────────────────────────────────

    public function photos()
    {
        return $this->hasMany(Photo::class);
    }

    public function publishedPhotos()
    {
        return $this->hasMany(Photo::class)->where('is_published', true);
    }
}
