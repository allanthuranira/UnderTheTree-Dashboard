<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Video extends Model
{
    protected $fillable = [
        'chapter_id', 'title', 'description', 'source_type', 'file_path', 'url', 'poster_path',
        'duration', 'show_on_home', 'is_visible', 'sort_order',
    ];

    protected function casts(): array
    {
        return ['show_on_home' => 'boolean', 'is_visible' => 'boolean'];
    }

    protected static function booted(): void
    {
        static::deleting(function (Video $v) {
            foreach ([$v->file_path, $v->poster_path] as $path) {
                if ($path) {
                    Storage::disk('public')->delete($path);
                }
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

    private function youtubeId(): ?string
    {
        return preg_match('~(?:youtu\.be/|youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/))([A-Za-z0-9_-]{11})~', (string) $this->url, $m) ? $m[1] : null;
    }

    private function vimeoId(): ?string
    {
        return preg_match('~vimeo\.com/(?:video/)?(\d+)~', (string) $this->url, $m) ? $m[1] : null;
    }

    /** What the video modal should play: a <video> file or an <iframe> embed. */
    public function player(): array
    {
        if ($this->source_type === 'upload' && $this->file_path) {
            return ['kind' => 'file', 'src' => media_url($this->file_path)];
        }
        if ($id = $this->youtubeId()) {
            return ['kind' => 'iframe', 'src' => "https://www.youtube.com/embed/{$id}?rel=0&autoplay=1"];
        }
        if ($id = $this->vimeoId()) {
            return ['kind' => 'iframe', 'src' => "https://player.vimeo.com/video/{$id}?autoplay=1"];
        }

        return ['kind' => 'file', 'src' => (string) $this->url];
    }

    public function getThumbUrlAttribute(): ?string
    {
        if ($this->poster_path) {
            return media_url($this->poster_path);
        }
        if ($id = $this->youtubeId()) {
            return "https://img.youtube.com/vi/{$id}/hqdefault.jpg";
        }

        return null;
    }
}
