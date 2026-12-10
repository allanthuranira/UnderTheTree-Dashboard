<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Chapter;
use App\Models\GalleryImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ImageController extends Controller
{
    public function index(Chapter $chapter)
    {
        $images = $chapter->images()->get();

        return view('admin.gallery', compact('chapter', 'images'));
    }

    public function store(Request $request, Chapter $chapter): RedirectResponse
    {
        $request->validate([
            'images' => 'required|array|max:40',
            'images.*' => 'image|max:12288',
            'caption' => 'nullable|string|max:200', // optional; applied to every file in this batch
        ], [
            'images.*.image' => 'Each file must be a picture (jpg, png, webp or gif).',
            'images.*.max' => 'Each picture must be 12 MB or smaller.',
        ]);

        $order = $chapter->images()->max('sort_order') ?? 0;
        foreach ($request->file('images') as $file) {
            $chapter->images()->create([
                'path' => $file->store("chapters/{$chapter->id}/gallery", 'public'),
                'caption' => $request->filled('caption') ? $request->input('caption') : null,
                'show_on_home' => $request->boolean('show_on_home', true),
                'sort_order' => ++$order,
            ]);
        }

        return back()->with('status', count($request->file('images')).' photo(s) uploaded.');
    }

    public function update(Request $request, GalleryImage $image): RedirectResponse
    {
        $data = $request->validate([
            'caption' => 'nullable|string|max:200',
            'sort_order' => 'nullable|integer|min:0|max:9999',
        ]);

        $image->update([
            'caption' => $data['caption'] ?? null,
            'sort_order' => (int) ($data['sort_order'] ?? $image->sort_order),
            'show_on_home' => $request->boolean('show_on_home'),
            'is_visible' => $request->boolean('is_visible'),
        ]);

        return back()->with('status', 'Photo saved.');
    }

    public function destroy(GalleryImage $image): RedirectResponse
    {
        $image->delete();

        return back()->with('status', 'Photo deleted.');
    }
}
