<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PageSection extends Model
{
    /** Sections of the home page (chapter_id = null). */
    public const HOME = [
        'stats' => ['label' => 'Overall numbers', 'title' => 'Our impact so far', 'subtitle' => 'Across every chapter of the Series.', 'nav' => null, 'limit' => null],
        'chapters' => ['label' => 'Chapter summaries', 'title' => 'The journey, chapter by chapter', 'subtitle' => 'Each community. Each conversation. Each commitment.', 'nav' => 'Chapters', 'limit' => null],
        'gallery' => ['label' => 'Photo gallery', 'title' => 'Faces of the journey', 'subtitle' => 'Moments from under the trees.', 'nav' => 'Gallery', 'limit' => 8],
        'videos' => ['label' => 'Documentary videos', 'title' => 'Hear it from the community', 'subtitle' => 'Their stories, in their own voices.', 'nav' => 'Videos', 'limit' => 3],
        'stories' => ['label' => 'Written stories & testimonials', 'title' => 'Stories from under the tree', 'subtitle' => 'What was heard, what was done, what changed.', 'nav' => 'Stories', 'limit' => 3],
        'next' => ['label' => 'Next chapter & partnership invitation', 'title' => 'The conversation continues', 'subtitle' => 'Every chapter begins under a tree, with a community ready to be heard. See where the Series is heading next.', 'nav' => null, 'limit' => null],
    ];

    /** Sections of every chapter page. */
    public const CHAPTER = [
        'about' => ['label' => 'The story (written text)', 'title' => 'The story', 'subtitle' => null, 'nav' => 'Story', 'limit' => null],
        'cards' => ['label' => 'Number cards', 'title' => 'At a glance', 'subtitle' => null, 'nav' => null, 'limit' => null],
        'gallery' => ['label' => 'Photo gallery', 'title' => 'Gallery', 'subtitle' => 'The people and places of this chapter.', 'nav' => 'Gallery', 'limit' => null],
        'videos' => ['label' => 'Video stories', 'title' => 'Video stories', 'subtitle' => null, 'nav' => 'Videos', 'limit' => null],
        'stories' => ['label' => 'Voices & testimonials', 'title' => 'Voices & testimonials', 'subtitle' => null, 'nav' => 'Stories', 'limit' => null],
    ];

    protected $fillable = ['chapter_id', 'key', 'title', 'subtitle', 'nav_label', 'item_limit', 'is_visible', 'sort_order'];

    protected function casts(): array
    {
        return ['is_visible' => 'boolean'];
    }

    public static function seedDefaults(?int $chapterId = null): void
    {
        $i = 0;
        foreach ($chapterId ? self::CHAPTER : self::HOME as $key => $d) {
            static::firstOrCreate(
                ['chapter_id' => $chapterId, 'key' => $key],
                [
                    'title' => $d['title'], 'subtitle' => $d['subtitle'], 'nav_label' => $d['nav'],
                    'item_limit' => $d['limit'], 'is_visible' => true, 'sort_order' => ++$i,
                ]
            );
        }
    }

    public function scopeVisible(Builder $q): Builder
    {
        return $q->where('is_visible', true);
    }

    public function scopeOrdered(Builder $q): Builder
    {
        return $q->orderBy('sort_order')->orderBy('id');
    }

    public function chapter(): BelongsTo
    {
        return $this->belongsTo(Chapter::class);
    }

    public function getLabelAttribute(): string
    {
        $defs = $this->chapter_id ? self::CHAPTER : self::HOME;

        return $defs[$this->key]['label'] ?? ucfirst($this->key);
    }

    public function getMenuLabelAttribute(): ?string
    {
        return $this->nav_label ?: null;
    }
}
