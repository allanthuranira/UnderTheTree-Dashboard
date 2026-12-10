<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Chapter extends Model
{
    public const STATUSES = ['completed' => 'Completed', 'ongoing' => 'Ongoing', 'upcoming' => 'Upcoming'];

    protected $fillable = [
        'title', 'slug', 'tagline', 'location', 'county', 'campus', 'status', 'event_date',
        'summary', 'body', 'cover_image', 'is_published', 'show_on_home', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'is_published' => 'boolean',
            'show_on_home' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::created(fn (Chapter $c) => PageSection::seedDefaults($c->id));

        static::deleting(function (Chapter $c) {
            foreach (['images', 'videos', 'stories'] as $relation) {
                $c->{$relation}->each->delete(); // each model removes its own files
            }
            if ($c->cover_image) {
                Storage::disk('public')->delete($c->cover_image);
            }
        });
    }

    public function scopePublished(Builder $q): Builder
    {
        return $q->where('is_published', true);
    }

    public function scopeOrdered(Builder $q): Builder
    {
        return $q->orderBy('sort_order')->orderBy('id');
    }

    public function cards(): HasMany
    {
        return $this->hasMany(Card::class)->orderBy('sort_order')->orderBy('id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(GalleryImage::class)->orderBy('sort_order')->orderBy('id');
    }

    public function videos(): HasMany
    {
        return $this->hasMany(Video::class)->orderBy('sort_order')->orderBy('id');
    }

    public function stories(): HasMany
    {
        return $this->hasMany(Story::class)->orderBy('sort_order')->orderBy('id');
    }

    public function sections(): HasMany
    {
        return $this->hasMany(PageSection::class)->orderBy('sort_order')->orderBy('id');
    }

    public function getCoverUrlAttribute(): ?string
    {
        return media_url($this->cover_image);
    }

    public function getPlaceAttribute(): string
    {
        return implode(', ', array_filter([$this->location, $this->county]));
    }

    public function getPublicUrlAttribute(): string
    {
        return route('chapters.show', ['slug' => $this->slug]);
    }

    public function getIsUpcomingAttribute(): bool
    {
        return $this->status === 'upcoming';
    }
}
