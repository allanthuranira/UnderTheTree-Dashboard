<?php

namespace App\Support;

use App\Models\Card;
use App\Models\Chapter;
use Illuminate\Support\Collection;

/** Adds chapter numbers up so the home page always reflects the latest chapter data. */
class Impact
{
    public static function sums(): array
    {
        $sums = Card::query()
            ->whereNotNull('chapter_id')
            ->whereNotNull('metric_key')
            ->where('is_visible', true)
            ->whereHas('chapter', fn ($q) => $q->where('is_published', true))
            ->get(['metric_key', 'value'])
            ->groupBy('metric_key')
            ->map(fn ($group) => $group->sum(fn (Card $c) => $c->numeric()))
            ->all();

        $sums['chapters_completed'] = Chapter::published()->where('status', 'completed')->count();

        return $sums;
    }

    /** Replaces the value of "auto-sum" cards with the live total. */
    public static function resolve(Collection $cards): Collection
    {
        $sums = self::sums();

        return $cards->map(function (Card $card) use ($sums) {
            if ($card->aggregate && $card->metric_key && isset($sums[$card->metric_key])) {
                $card->value = number_format($sums[$card->metric_key]);
            }

            return $card;
        });
    }
}
