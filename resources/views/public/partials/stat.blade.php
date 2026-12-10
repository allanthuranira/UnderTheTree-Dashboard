@php
    $raw = (string) $card->value;
    $countable = preg_match('/^\d{1,3}(,\d{3})*$|^\d+$/', $raw) === 1;
@endphp
<article class="stat stat--{{ $card->color }}">
    <span class="stat-ic">{{ icon($card->icon) }}</span>
    <div class="stat-val">
        <span @if($countable) data-count="{{ (int) str_replace(',', '', $raw) }}" @endif>{{ $raw }}</span>@if($card->suffix)<small>{{ $card->suffix }}</small>@endif
    </div>
    <h3 class="stat-label">{{ $card->label }}</h3>
    @if($card->description)<p class="stat-desc">{{ $card->description }}</p>@endif
</article>
