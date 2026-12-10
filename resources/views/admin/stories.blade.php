@extends('layouts.admin')
@section('title', 'Stories · '.$chapter->title)
@section('heading', 'Stories & testimonials')

@section('content')
@include('admin.partials.tabs', ['chapter' => $chapter, 'active' => 'stories'])

<div class="note"><b>Testimonial</b> = a short quote from a person. <b>Story</b> = a longer read. Long texts show a “Read the full story” button automatically.</div>

<form class="panel form" method="post" enctype="multipart/form-data" action="{{ route('admin.chapter.stories.store', $chapter) }}">
    @csrf
    <h2>Add a story or testimonial</h2>
    @include('admin.partials.story-fields', ['story' => new \App\Models\Story(['kind' => 'testimonial']), 'isNew' => true])
    <div class="btn-row"><button class="btn primary" type="submit">Add</button></div>
</form>

<h2 class="mt">{{ $stories->count() }} item{{ $stories->count() === 1 ? '' : 's' }}</h2>
@foreach($stories as $story)
    <details class="panel item {{ $story->is_visible ? '' : 'is-off' }}">
        <summary>
            <strong>{{ $story->title ?: \Illuminate\Support\Str::limit($story->body, 60) }}</strong>
            <span class="muted">{{ \App\Models\Story::KINDS[$story->kind] ?? '' }}{{ $story->author ? ' · '.$story->author : '' }}{{ $story->show_on_home ? ' · on home page' : '' }}{{ $story->is_visible ? '' : ' · hidden' }}</span>
        </summary>
        <form class="form" method="post" enctype="multipart/form-data" action="{{ route('admin.stories.update', $story) }}">
            @csrf @method('PUT')
            @include('admin.partials.story-fields', ['story' => $story, 'isNew' => false])
            <div class="btn-row">
                <button class="btn primary" type="submit">Save</button>
                <button class="btn bad" type="submit" form="del-story-{{ $story->id }}">Delete</button>
            </div>
        </form>
        <form id="del-story-{{ $story->id }}" method="post" action="{{ route('admin.stories.destroy', $story) }}" data-confirm="Delete this story permanently?">@csrf @method('DELETE')</form>
    </details>
@endforeach
@endsection
