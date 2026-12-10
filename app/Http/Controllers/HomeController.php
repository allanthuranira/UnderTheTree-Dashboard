<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\Chapter;
use App\Models\GalleryImage;
use App\Models\PageSection;
use App\Models\Story;
use App\Models\Video;
use App\Support\Impact;
use Illuminate\Support\Collection;

class HomeController extends Controller
{
    public function index()
    {
        PageSection::seedDefaults(null);
        $sections = PageSection::whereNull('chapter_id')->visible()->ordered()->get();

        $chapters = Chapter::published()->where('show_on_home', true)->ordered()
            ->with(['cards' => fn ($q) => $q->where('is_visible', true)->where('show_in_summary', true)->orderBy('sort_order')->orderBy('id')])
            ->get();
        $publishedIds = Chapter::published()->pluck('id');

        $blocks = collect();
        foreach ($sections as $section) {
            $limit = $section->item_limit;
            $data = match ($section->key) {
                'stats' => Impact::resolve(Card::whereNull('chapter_id')->visible()->ordered()->get()),
                'chapters' => $chapters,
                'gallery' => $this->gallery($publishedIds, $limit ?: 8),
                'videos' => Video::visible()->where('show_on_home', true)->whereIn('chapter_id', $publishedIds)
                    ->with('chapter')->orderBy('sort_order')->latest('id')->limit($limit ?: 3)->get(),
                'stories' => Story::visible()->where('show_on_home', true)->whereIn('chapter_id', $publishedIds)
                    ->with('chapter')->orderBy('sort_order')->latest('id')->limit($limit ?: 3)->get(),
                'next' => Chapter::published()->where('status', 'upcoming')->ordered()->get(),
                default => collect(),
            };

            // A section with nothing to show quietly disappears, so the page never has empty gaps.
            // The "next chapter" section stays: it still carries the partnership pathway.
            if ($section->key !== 'next' && $data->isEmpty()) {
                continue;
            }
            $blocks->push(['section' => $section, 'data' => $data]);
        }

        $navLinks = $blocks->filter(fn ($b) => filled($b['section']->nav_label))
            ->mapWithKeys(fn ($b) => [$b['section']->nav_label => '#sec-'.$b['section']->key])->all();

        return view('home', compact('blocks', 'navLinks', 'chapters'));
    }

    /** Takes photos from every chapter in turn so one chapter never dominates the home gallery. */
    private function gallery(Collection $chapterIds, int $limit): Collection
    {
        $perChapter = GalleryImage::visible()->where('show_on_home', true)->whereIn('chapter_id', $chapterIds)
            ->with('chapter')->orderBy('sort_order')->orderByDesc('id')->get()->groupBy('chapter_id')->values();

        $out = collect();
        $round = 0;
        while ($out->count() < $limit && $perChapter->contains(fn ($g) => $g->has($round))) {
            foreach ($perChapter as $group) {
                if ($group->has($round) && $out->count() < $limit) {
                    $out->push($group[$round]);
                }
            }
            $round++;
        }

        return $out;
    }
}
