@extends('layouts.admin')
@php $isNew = ! $chapter->exists; @endphp
@section('title', $isNew ? 'New chapter' : $chapter->title)
@section('heading', $isNew ? 'New chapter' : 'Chapter details')

@section('content')
@unless($isNew) @include('admin.partials.tabs', ['chapter' => $chapter, 'active' => 'details']) @endunless

<form class="panel form" method="post" enctype="multipart/form-data"
      action="{{ $isNew ? route('admin.chapters.store') : route('admin.chapters.update', $chapter) }}">
    @csrf
    @unless($isNew) @method('PUT') @endunless

    <div class="cols">
        <label class="span2">Chapter title <span class="req">*</span>
            <input name="title" value="{{ old('title', $chapter->title) }}" required maxlength="150" placeholder="e.g. Chini ya Mnazi (Ganze)">
            <small>Shown everywhere: cards, headings, photo captions. Rename it any time.</small>
        </label>
        <label class="span2">Short tagline
            <input name="tagline" value="{{ old('tagline', $chapter->tagline) }}" maxlength="200" placeholder="Launch · community priorities · partnerships">
        </label>
        <label>Town / community
            <input name="location" value="{{ old('location', $chapter->location) }}" placeholder="Ganze">
        </label>
        <label>County
            <input name="county" value="{{ old('county', $chapter->county) }}" placeholder="Kilifi">
        </label>
        <label>Campus
            <input name="campus" value="{{ old('campus', $chapter->campus) }}" placeholder="KSG Mombasa Campus">
        </label>
        <label>Date of the outreach
            <input type="date" name="event_date" value="{{ old('event_date', optional($chapter->event_date)->format('Y-m-d')) }}">
        </label>
        <label>Status
            <select name="status">
                @foreach(\App\Models\Chapter::STATUSES as $k => $label)
                    <option value="{{ $k }}" @selected(old('status', $chapter->status) === $k)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <label>Position (smaller = earlier)
            <input type="number" name="sort_order" min="0" max="9999" value="{{ old('sort_order', $chapter->sort_order ?? 0) }}">
        </label>
        <label class="span2">Web address ending
            <input name="slug" value="{{ old('slug', $chapter->slug) }}" maxlength="150" placeholder="left empty = made from the title">
            <small>Your site will use <code>/chapters/<b>this-part</b></code>. Changing it breaks old links to this chapter.</small>
        </label>
        <label class="span2">Summary (shown on the chapter card and at the top of the chapter page)
            <textarea name="summary" rows="3" maxlength="700">{{ old('summary', $chapter->summary) }}</textarea>
        </label>
        <label class="span2">The written story
            <textarea name="body" rows="12" placeholder="What was heard, what was done, who partnered, what changed. Leave a blank line between paragraphs.">{{ old('body', $chapter->body) }}</textarea>
        </label>
        <div class="span2 media-row">
            <label>Cover photo
                <input type="file" name="cover" accept="image/*">
                <small>Used on the home page card and the top of the chapter page.</small>
            </label>
            @if($chapter->cover_url)
                <div class="thumb-box">
                    <img src="{{ $chapter->cover_url }}" alt="">
                    <label class="check"><input type="checkbox" name="remove_cover" value="1"> Remove cover</label>
                </div>
            @endif
        </div>
        <div class="span2 toggles">
            <label class="switch"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $chapter->is_published))><span></span> Published (visible on the website)</label>
            <label class="switch"><input type="checkbox" name="show_on_home" value="1" @checked(old('show_on_home', $chapter->show_on_home))><span></span> Show this chapter on the home page</label>
            @if($isNew)
                <label class="switch"><input type="checkbox" name="with_default_cards" value="1" checked><span></span> Start with the four standard number cards (trained, certificates, issues, scholarships)</label>
            @endif
        </div>
    </div>

    <div class="btn-row">
        <button class="btn primary" type="submit">{{ $isNew ? 'Create chapter' : 'Save changes' }}</button>
        <a class="btn" href="{{ route('admin.chapters.index') }}">Cancel</a>
    </div>
</form>

@unless($isNew)
    <form class="panel danger" method="post" action="{{ route('admin.chapters.destroy', $chapter) }}" data-confirm="Delete this whole chapter with all its cards, photos, videos and stories? This cannot be undone.">
        @csrf @method('DELETE')
        <div>
            <h3>Delete this chapter</h3>
            <p class="muted">Removes the chapter and everything uploaded to it. To only take it off the website, untick “Published” above instead.</p>
        </div>
        <button class="btn bad" type="submit">Delete chapter</button>
    </form>
@endunless
@endsection
