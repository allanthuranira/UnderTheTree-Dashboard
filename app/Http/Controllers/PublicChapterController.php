<?php

namespace App\Http\Controllers;

use App\Models\Chapter;
use App\Models\PageSection;

class PublicChapterController extends Controller
{
    public function show(string $slug)
    {
        $chapter = Chapter::published()->where('slug', $slug)->firstOrFail();
        PageSection::seedDefaults($chapter->id);
        $sections = $chapter->sections()->where('is_visible', true)->get();

        $blocks = collect();
        foreach ($sections as $section) {
            $limit = $section->item_limit;
            $data = match ($section->key) {
                'about' => filled($chapter->body) ? collect([$chapter->body]) : collect(),
                'cards' => $chapter->cards()->where('is_visible', true)->get(),
                'gallery' => $chapter->images()->where('is_visible', true)->when($limit, fn ($q) => $q->limit($limit))->get()->each->setRelation('chapter', $chapter),
                'videos' => $chapter->videos()->where('is_visible', true)->when($limit, fn ($q) => $q->limit($limit))->get()->each->setRelation('chapter', $chapter),
                'stories' => $chapter->stories()->where('is_visible', true)->when($limit, fn ($q) => $q->limit($limit))->get()->each->setRelation('chapter', $chapter),
                default => collect(),
            };
            if ($data->isNotEmpty()) {
                $blocks->push(['section' => $section, 'data' => $data]);
            }
        }

        $navLinks = $blocks->filter(fn ($b) => filled($b['section']->nav_label))
            ->mapWithKeys(fn ($b) => [$b['section']->nav_label => '#sec-'.$b['section']->key])->all();

        $others = Chapter::published()->where('id', '!=', $chapter->id)->ordered()->get();

        return view('chapter', compact('chapter', 'blocks', 'navLinks', 'others'));
    }
}
