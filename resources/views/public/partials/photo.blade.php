@php
    $chapterName = $image->chapter?->title ?? '';
    $place = $image->chapter?->place ?? '';
    $caption = $image->caption;
    $alt = $caption ?: ($chapterName ? 'Photo from '.$chapterName : 'Photo');
@endphp
<figure class="photo"
        data-photo
        data-src="{{ $image->url }}"
        data-chapter="{{ $chapterName }}"
        data-caption="{{ $caption }}"
        tabindex="0">
    <div class="photo-inner">
        <div class="photo-front">
            <img src="{{ $image->url }}" alt="{{ $alt }}" loading="lazy">
            <figcaption class="photo-cap">
                <span class="chip">{{ $chapterName }}</span>
                @if($caption)<span class="cap-text">{{ $caption }}</span>@elseif($place)<span class="cap-text">{{ $place }}</span>@endif
            </figcaption>
        </div>
        <div class="photo-back" style="background-image:url('{{ $image->url }}')">
            <div class="back-in">
                <span class="chip">{{ $chapterName }}</span>
                <p>{{ $caption ?: $place }}</p>
                <span class="back-hint">View photo</span>
            </div>
        </div>
    </div>
</figure>
