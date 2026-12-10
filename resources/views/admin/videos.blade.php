@extends('layouts.admin')
@section('title', 'Videos · '.$chapter->title)
@section('heading', 'Video stories')

@section('content')
@include('admin.partials.tabs', ['chapter' => $chapter, 'active' => 'videos'])

<div class="note">Upload the full-length video (MP4 recommended, up to 1 GB), or paste a YouTube / Vimeo link for very large files. A cover image is optional; YouTube links get one automatically.</div>

<form class="panel form" method="post" enctype="multipart/form-data" action="{{ route('admin.chapter.videos.store', $chapter) }}">
    @csrf
    <h2>Add a video</h2>
    @include('admin.partials.video-fields', ['video' => new \App\Models\Video(['source_type' => 'upload']), 'isNew' => true])
    <div class="btn-row"><button class="btn primary" type="submit" data-busy="Uploading… please wait">Add video</button></div>
</form>

<h2 class="mt">{{ $videos->count() }} video{{ $videos->count() === 1 ? '' : 's' }}</h2>
@foreach($videos as $video)
    <details class="panel item {{ $video->is_visible ? '' : 'is-off' }}">
        <summary>
            <strong>{{ $video->title }}</strong>
            <span class="muted">{{ $video->source_type === 'upload' ? 'Uploaded file' : 'Link' }}{{ $video->show_on_home ? ' · on home page' : '' }}{{ $video->is_visible ? '' : ' · hidden' }}</span>
        </summary>
        <form class="form" method="post" enctype="multipart/form-data" action="{{ route('admin.videos.update', $video) }}">
            @csrf @method('PUT')
            @include('admin.partials.video-fields', ['video' => $video, 'isNew' => false])
            <div class="btn-row">
                <button class="btn primary" type="submit" data-busy="Saving… please wait">Save</button>
                <button class="btn bad" type="submit" form="del-vid-{{ $video->id }}">Delete</button>
            </div>
        </form>
        <form id="del-vid-{{ $video->id }}" method="post" action="{{ route('admin.videos.destroy', $video) }}" data-confirm="Delete this video and its file permanently?">@csrf @method('DELETE')</form>
    </details>
@endforeach
@endsection
