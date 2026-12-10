@php
    $long = mb_strlen($story->body) > 260;
    $isQuote = $story->kind === 'testimonial';
@endphp
<article class="story story--{{ $story->kind }}"
         data-story
         data-title="{{ $story->title }}"
         data-by="{{ trim($story->author.($story->role ? ' · '.$story->role : '')) }}"
         data-chapter="{{ $story->chapter?->title }}">
    @if($story->chapter)<span class="chip">{{ $story->chapter->title }}</span>@endif
    @if($story->title)<h3>{{ $story->title }}</h3>@endif

    <div class="story-text {{ $isQuote ? 'quote' : '' }}">
        @if($long)
            <p>{{ \Illuminate\Support\Str::limit($story->body, 260) }}</p>
        @else
            {{ paragraphs($story->body) }}
        @endif
    </div>
    <div class="story-full" hidden>{{ paragraphs($story->body) }}</div>

    <footer class="story-foot">
        @if($story->photo_url)
            <img class="avatar" src="{{ $story->photo_url }}" alt="{{ $story->author }}" loading="lazy">
        @endif
        <div>
            @if($story->author)<strong>{{ $story->author }}</strong>@endif
            @if($story->role)<span>{{ $story->role }}</span>@endif
        </div>
        @if($long)<button type="button" class="link-btn" data-story-open>Read the full story {{ icon('arrow') }}</button>@endif
    </footer>
</article>
