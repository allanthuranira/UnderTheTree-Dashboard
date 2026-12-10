<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Card extends Model
{
    public const COLORS = [
        'green' => 'Forest green',
        'dark' => 'Deep green',
        'gold' => 'Gold',
        'light' => 'Soft green',
        'sand' => 'Sand',
    ];

    /** Suggested metric keys. Free text is allowed too: any key can be summed on the home page. */
    public const METRICS = [
        'people_trained' => 'People trained',
        'certificates_issued' => 'Certificates issued',
        'issues_addressed' => 'Pressing issues addressed',
        'scholarships_offered' => 'Scholarships offered',
        'people_reached' => 'People reached',
        'chapters_completed' => 'Chapters held (automatic count)',
    ];

    protected $fillable = [
        'chapter_id', 'label', 'value', 'suffix', 'icon', 'description', 'color', 'metric_key',
        'aggregate', 'show_in_summary', 'is_visible', 'sort_order',
    ];

    protected function casts(): array
    {
        return ['aggregate' => 'boolean', 'show_in_summary' => 'boolean', 'is_visible' => 'boolean'];
    }

    public static function seedDefaultsFor(int $chapterId): void
    {
        $defaults = [
            ['People trained', 'people_trained', 'users', 'green'],
            ['Certificates issued', 'certificates_issued', 'certificate', 'gold'],
            ['Pressing issues addressed', 'issues_addressed', 'issue', 'dark'],
            ['Scholarships offered', 'scholarships_offered', 'scholarship', 'light'],
        ];
        foreach ($defaults as $i => [$label, $metric, $icon, $color]) {
            static::create([
                'chapter_id' => $chapterId, 'label' => $label, 'value' => '0', 'metric_key' => $metric,
                'icon' => $icon, 'color' => $color, 'show_in_summary' => $i < 3, 'sort_order' => $i + 1,
            ]);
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

    /** "1,200+" -> 1200. Used when adding chapter cards up for the home page. */
    public function numeric(): float
    {
        return (float) preg_replace('/[^0-9.]/', '', (string) $this->value);
    }
}
