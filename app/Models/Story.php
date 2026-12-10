<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Story extends Model
{
    public const KINDS = ['testimonial' => 'Testimonial (quote)', 'story' => 'Story (longer read)'];

    protected $fillable = ['chapter_id', 'kind', 'title', 'author', 'role', 'body', 'photo_path', 'show_on_home', 'is_visible', 'sort_order'];

    protected function casts(): array
    {
        return ['show_on_home' => 'boolean', 'is_visible' => 'boolean'];
    }

    protected static function booted(): void
    {
        static::deleting(function (Story $s) {
            if ($s->photo_path) {
                Storage::disk('public')->delete($s->photo_path);
            }
        });
    }

    public function scopeVisible(Builder $q): Builder
    {
        return $q->where('is_visible', true);
    }

    public function chapter(): BelongsTo
    {
        return $this->belongsTo(Chapter::class);
    }

    public function getPhotoUrlAttribute(): ?string
    {
        return media_url($this->photo_path);
    }
}
