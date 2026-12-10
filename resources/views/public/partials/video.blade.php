@php($player = $video->player())
<article class="vcard"
         data-video
         data-kind="{{ $player['kind'] }}"
         data-src="{{ $player['src'] }}"
         data-title="{{ $video->title }}"
         data-desc="{{ $video->description }}"
         data-chapter="{{ $video->chapter?->title }}">
    <button class="vthumb" type="button" aria-label="Play {{ $video->title }}">
        @if($video->thumb_url)
            <img src="{{ $video->thumb_url }}" alt="" loading="lazy">
        @elseif($player['kind'] === 'file' && $player['src'])
            <video src="{{ $player['src'] }}#t=0.8" preload="metadata" muted playsinline tabindex="-1"></video>
        @else
            <span class="vthumb-blank"></span>
        @endif
        <span class="vplay">{{ icon('play') }}</span>
        @if($video->chapter)<span class="chip vchip">{{ $video->chapter->title }}</span>@endif
        @if($video->duration)<span class="vdur">{{ $video->duration }}</span>@endif
    </button>
    <div class="vbody">
        <h3>{{ $video->title }}</h3>
        @if($video->description)<p>{{ \Illuminate\Support\Str::limit($video->description, 140) }}</p>@endif
    </div>
</article>
