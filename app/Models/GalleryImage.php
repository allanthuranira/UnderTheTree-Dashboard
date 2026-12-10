<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class GalleryImage extends Model
{
    protected $fillable = ['chapter_id', 'path', 'caption', 'show_on_home', 'is_visible', 'sort_order'];

    protected function casts(): array
    {
        return ['show_on_home' => 'boolean', 'is_visible' => 'boolean'];
    }

    protected static function booted(): void
    {
        static::deleting(fn (GalleryImage $g) => Storage::disk('public')->delete($g->path));
    }

    public function scopeVisible(Builder $q): Builder
    {
        return $q->where('is_visible', true);
    }

    public function chapter(): BelongsTo
    {
        return $this->belongsTo(Chapter::class);
    }

    public function getUrlAttribute(): string
    {
        return media_url($this->path);
    }
}
