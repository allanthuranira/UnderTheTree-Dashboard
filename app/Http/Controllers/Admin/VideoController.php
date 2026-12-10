<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Chapter;
use App\Models\Video;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VideoController extends Controller
{
    private const MIMES = 'video/mp4,video/webm,video/quicktime,video/x-m4v,video/x-matroska';

    public function index(Chapter $chapter)
    {
        $videos = $chapter->videos()->get();

        return view('admin.videos', compact('chapter', 'videos'));
    }

    public function store(Request $request, Chapter $chapter): RedirectResponse
    {
        $data = $this->validated($request, true);
        $data['sort_order'] = ($chapter->videos()->max('sort_order') ?? 0) + 1;
        $data['is_visible'] = true;
        $this->storeFiles($request, $chapter, $data);
        $chapter->videos()->create($data);

        return back()->with('status', 'Video added.');
    }

    public function update(Request $request, Video $video): RedirectResponse
    {
        $data = $this->validated($request, false, $video);
        $data['is_visible'] = $request->boolean('is_visible');
        $data['sort_order'] = (int) $request->input('sort_order', $video->sort_order);

        if ($request->boolean('remove_poster') && $video->poster_path) {
            Storage::disk('public')->delete($video->poster_path);
            $data['poster_path'] = null;
        }
        if ($request->hasFile('video')) {
            $this->deleteFile($video->file_path);
        }
        if ($request->hasFile('poster')) {
            $this->deleteFile($video->poster_path);
        }
        if ($data['source_type'] === 'link' && $video->file_path) {
            $this->deleteFile($video->file_path); // switched from upload to a link
            $data['file_path'] = null;
        }

        $this->storeFiles($request, $video->chapter, $data);
        $video->update($data);

        return back()->with('status', 'Video saved.');
    }

    public function destroy(Video $video): RedirectResponse
    {
        $video->delete();

        return back()->with('status', 'Video deleted.');
    }

    private function validated(Request $request, bool $creating, ?Video $video = null): array
    {
        $needsFile = $creating || ! ($video?->file_path);

        $data = $request->validate([
            'title' => 'required|string|max:160',
            'description' => 'nullable|string|max:1500',
            'source_type' => 'required|in:upload,link',
            'video' => ['nullable', 'file', 'mimetypes:'.self::MIMES, 'max:1048576', $request->input('source_type') === 'upload' && $needsFile ? 'required' : 'nullable'],
            'url' => ['nullable', 'url', 'max:1000', $request->input('source_type') === 'link' ? 'required' : 'nullable'],
            'poster' => 'nullable|image|max:8192',
            'duration' => 'nullable|string|max:20',
        ], [
            'video.max' => 'The video is larger than 1 GB. Compress it, or upload it to YouTube/Vimeo and paste the link instead.',
            'video.mimetypes' => 'Please upload an MP4, WebM or MOV video.',
            'video.required' => 'Choose a video file to upload.',
            'url.required' => 'Paste the video link (YouTube, Vimeo or a direct .mp4 address).',
        ]);

        unset($data['video'], $data['poster']);
        $data['show_on_home'] = $request->boolean('show_on_home');
        if ($data['source_type'] === 'upload') {
            $data['url'] = null;
        }

        return $data;
    }

    private function storeFiles(Request $request, Chapter $chapter, array &$data): void
    {
        if ($request->hasFile('video') && $data['source_type'] === 'upload') {
            $data['file_path'] = $request->file('video')->store("chapters/{$chapter->id}/videos", 'public');
        }
        if ($request->hasFile('poster')) {
            $data['poster_path'] = $request->file('poster')->store("chapters/{$chapter->id}/posters", 'public');
        }
    }

    private function deleteFile(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
