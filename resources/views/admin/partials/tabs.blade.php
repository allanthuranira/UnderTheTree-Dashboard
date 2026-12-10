@php
    $items = $chapter
        ? [
            ['details', 'Details', route('admin.chapters.edit', $chapter)],
            ['cards', 'Number cards', route('admin.chapter.cards', $chapter)],
            ['gallery', 'Photo gallery', route('admin.chapter.gallery', $chapter)],
            ['videos', 'Videos', route('admin.chapter.videos', $chapter)],
            ['stories', 'Stories & testimonials', route('admin.chapter.stories', $chapter)],
            ['layout', 'Page layout', route('admin.chapter.layout', $chapter)],
        ]
        : [
            ['cards', 'Overall numbers', route('admin.home.cards')],
            ['layout', 'Layout & headings', route('admin.home.layout')],
        ];
@endphp
<div class="tabs">
    <div class="tabs-title">
        <strong>{{ $chapter ? $chapter->title : 'Home page' }}</strong>
        @if($chapter)
            <a href="{{ $chapter->public_url }}" target="_blank" rel="noopener">View chapter page ↗</a>
        @else
            <a href="{{ route('home') }}" target="_blank" rel="noopener">View home page ↗</a>
        @endif
    </div>
    <nav>
        @foreach($items as [$key, $label, $url])
            <a href="{{ $url }}" class="{{ $active === $key ? 'on' : '' }}">{{ $label }}</a>
        @endforeach
    </nav>
</div>
