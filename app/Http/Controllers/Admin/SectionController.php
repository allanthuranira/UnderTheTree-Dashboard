<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageSection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SectionController extends Controller
{
    public function edit(Request $request)
    {
        $chapter = $request->route('chapter');
        PageSection::seedDefaults($chapter?->id); // makes sure every known section exists
        $sections = PageSection::where('chapter_id', $chapter?->id)->ordered()->get();

        return view('admin.layout', compact('chapter', 'sections'));
    }

    public function update(Request $request): RedirectResponse
    {
        $chapter = $request->route('chapter');
        $request->validate([
            'sections' => 'required|array',
            'sections.*.title' => 'nullable|string|max:150',
            'sections.*.subtitle' => 'nullable|string|max:500',
            'sections.*.nav_label' => 'nullable|string|max:40',
            'sections.*.item_limit' => 'nullable|integer|min:1|max:60',
            'sections.*.sort_order' => 'nullable|integer|min:0|max:999',
        ]);

        $sections = PageSection::where('chapter_id', $chapter?->id)->get()->keyBy('id');

        foreach ($request->input('sections', []) as $id => $row) {
            if (! $section = $sections->get($id)) {
                continue;
            }
            $section->update([
                'title' => $row['title'] ?? null,
                'subtitle' => $row['subtitle'] ?? null,
                'nav_label' => $row['nav_label'] ?? null,
                'item_limit' => ($row['item_limit'] ?? '') === '' ? null : (int) $row['item_limit'],
                'sort_order' => (int) ($row['sort_order'] ?? $section->sort_order),
                'is_visible' => ! empty($row['is_visible']),
            ]);
        }

        return back()->with('status', 'Page layout saved. The public page has been rearranged.');
    }
}
