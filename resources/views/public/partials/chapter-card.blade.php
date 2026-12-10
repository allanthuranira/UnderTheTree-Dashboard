<a class="ccard {{ $chapter->is_upcoming ? 'ccard--upcoming' : '' }}" href="{{ $chapter->public_url }}">
    <div class="ccard-img">
        @if($chapter->cover_url)
            <img src="{{ $chapter->cover_url }}" alt="" loading="lazy">
        @else
            <span class="ccard-ph">{{ icon('leaf') }}</span>
        @endif
        <span class="status status--{{ $chapter->status }}">{{ \App\Models\Chapter::STATUSES[$chapter->status] ?? $chapter->status }}</span>
    </div>
    <div class="ccard-body">
        <h3>{{ $chapter->title }}</h3>
        @if($chapter->tagline)<p class="ccard-tag">{{ $chapter->tagline }}</p>@endif
        @if($chapter->place)<p class="ccard-place">{{ icon('location') }} {{ $chapter->place }}@if($chapter->event_date) · {{ $chapter->event_date->format('M Y') }}@endif</p>@endif
        @if($chapter->cards->isNotEmpty())
            <ul class="ccard-nums">
                @foreach($chapter->cards->take(3) as $c)
                    <li><strong>{{ $c->value }}{{ $c->suffix }}</strong><span>{{ $c->label }}</span></li>
                @endforeach
            </ul>
        @elseif($chapter->summary)
            <p class="ccard-sum">{{ \Illuminate\Support\Str::limit($chapter->summary, 120) }}</p>
        @endif
        <span class="ccard-go">{{ $chapter->is_upcoming ? 'See what is planned' : 'Open the chapter' }} {{ icon('arrow') }}</span>
    </div>
</a>
