<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Card;
use App\Models\Chapter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ChapterController extends Controller
{
    public function index()
    {
        $chapters = Chapter::ordered()->withCount(['cards', 'images', 'videos', 'stories'])->get();

        return view('admin.chapters.index', compact('chapters'));
    }

    public function create()
    {
        return view('admin.chapters.form', ['chapter' => new Chapter(['status' => 'upcoming', 'is_published' => true, 'show_on_home' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['slug'] ?: $data['title']);
        $data['sort_order'] = (Chapter::max('sort_order') ?? 0) + 1;

        if ($request->hasFile('cover')) {
            $data['cover_image'] = $request->file('cover')->store('covers', 'public');
        }

        $chapter = Chapter::create($data);

        if ($request->boolean('with_default_cards')) {
            Card::seedDefaultsFor($chapter->id);
        }

        return redirect()->route('admin.chapters.edit', $chapter)->with('status', 'Chapter created. Add its numbers, photos, videos and stories from the tabs above.');
    }

    public function edit(Chapter $chapter)
    {
        return view('admin.chapters.form', compact('chapter'));
    }

    public function update(Request $request, Chapter $chapter): RedirectResponse
    {
        $data = $this->validated($request, $chapter);
        $data['slug'] = $this->uniqueSlug($data['slug'] ?: $data['title'], $chapter->id);

        if ($request->boolean('remove_cover') && $chapter->cover_image) {
            Storage::disk('public')->delete($chapter->cover_image);
            $data['cover_image'] = null;
        }
        if ($request->hasFile('cover')) {
            if ($chapter->cover_image) {
                Storage::disk('public')->delete($chapter->cover_image);
            }
            $data['cover_image'] = $request->file('cover')->store('covers', 'public');
        }

        $chapter->update($data);

        return back()->with('status', 'Chapter saved.');
    }

    public function destroy(Chapter $chapter): RedirectResponse
    {
        $chapter->delete();

        return redirect()->route('admin.chapters.index')->with('status', 'Chapter deleted together with its cards, photos, videos and stories.');
    }

    private function validated(Request $request, ?Chapter $chapter = null): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:150',
            'slug' => ['nullable', 'string', 'max:150'],
            'tagline' => 'nullable|string|max:200',
            'location' => 'nullable|string|max:120',
            'county' => 'nullable|string|max:120',
            'campus' => 'nullable|string|max:120',
            'status' => ['required', Rule::in(array_keys(Chapter::STATUSES))],
            'event_date' => 'nullable|date',
            'summary' => 'nullable|string|max:700',
            'body' => 'nullable|string|max:60000',
            'cover' => 'nullable|image|max:10240',
            'sort_order' => 'nullable|integer|min:0|max:9999',
        ]);

        unset($data['cover']);
        $data['is_published'] = $request->boolean('is_published');
        $data['show_on_home'] = $request->boolean('show_on_home');
        $data['sort_order'] = $data['sort_order'] ?? ($chapter->sort_order ?? 0);

        return $data;
    }

    private function uniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'chapter';
        $slug = $base;
        $i = 2;
        while (Chapter::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
