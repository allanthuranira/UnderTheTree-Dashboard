<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Chapter;
use App\Models\Story;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class StoryController extends Controller
{
    public function index(Chapter $chapter)
    {
        $stories = $chapter->stories()->get();

        return view('admin.stories', compact('chapter', 'stories'));
    }

    public function store(Request $request, Chapter $chapter): RedirectResponse
    {
        $data = $this->validated($request);
        $data['sort_order'] = ($chapter->stories()->max('sort_order') ?? 0) + 1;
        $data['is_visible'] = true;
        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store("chapters/{$chapter->id}/people", 'public');
        }
        $chapter->stories()->create($data);

        return back()->with('status', 'Story added.');
    }

    public function update(Request $request, Story $story): RedirectResponse
    {
        $data = $this->validated($request);
        $data['is_visible'] = $request->boolean('is_visible');
        $data['sort_order'] = (int) $request->input('sort_order', $story->sort_order);

        if ($request->boolean('remove_photo') && $story->photo_path) {
            Storage::disk('public')->delete($story->photo_path);
            $data['photo_path'] = null;
        }
        if ($request->hasFile('photo')) {
            if ($story->photo_path) {
                Storage::disk('public')->delete($story->photo_path);
            }
            $data['photo_path'] = $request->file('photo')->store("chapters/{$story->chapter_id}/people", 'public');
        }
        $story->update($data);

        return back()->with('status', 'Story saved.');
    }

    public function destroy(Story $story): RedirectResponse
    {
        $story->delete();

        return back()->with('status', 'Story deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'kind' => ['required', Rule::in(array_keys(Story::KINDS))],
            'title' => 'nullable|string|max:160',
            'author' => 'nullable|string|max:120',
            'role' => 'nullable|string|max:160',
            'body' => 'required|string|max:60000',
            'photo' => 'nullable|image|max:8192',
        ]);

        unset($data['photo']);
        $data['show_on_home'] = $request->boolean('show_on_home');

        return $data;
    }
}
