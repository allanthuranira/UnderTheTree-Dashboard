@extends('layouts.public')

@section('title', setting('site_name').' · '.setting('site_org'))
@section('body_class', 'page-home')

@section('content')
@php
    $firstChapters = $blocks->first(fn ($b) => $b['section']->key === 'chapters');
    $videoBlock = $blocks->first(fn ($b) => $b['section']->key === 'videos');
@endphp

<section class="hero" @if(setting('hero_image')) style="--hero-img:url('{{ media_url(setting('hero_image')) }}')" @endif>
    <div class="hero-sun" aria-hidden="true"></div>
    <div class="wrap hero-in">
        @if(setting('hero_eyebrow'))<p class="eyebrow">{{ setting('hero_eyebrow') }}</p>@endif
        <h1>{{ setting('hero_title') }}</h1>
        @if(setting('hero_text'))<p class="lead">{{ setting('hero_text') }}</p>@endif
        <div class="hero-cta">
            @if($firstChapters && setting('hero_cta_primary'))
                <a class="btn btn--gold" href="#sec-chapters">{{ setting('hero_cta_primary') }}</a>
            @endif
            @if($videoBlock && setting('hero_cta_secondary'))
                <a class="btn btn--ghost" href="#sec-videos">{{ setting('hero_cta_secondary') }}</a>
            @endif
        </div>
    </div>
</section>

<div class="page-sections">
@php $tone = 0; @endphp
@foreach($blocks as $block)
    @php
        $section = $block['section'];
        $data = $block['data'];
        if ($section->key !== 'stats') { $tone++; }
        $toneClass = $section->key === 'stats' ? 'section--stats' : ($tone % 2 ? 'tone-a' : 'tone-b');
    @endphp

    @switch($section->key)

        @case('stats')
            <section class="section {{ $toneClass }}" id="sec-stats">
                <div class="wrap">
                    @include('public.partials.section-head', ['section' => $section])
                    <div class="stats">
                        @foreach($data as $card) @include('public.partials.stat', ['card' => $card]) @endforeach
                    </div>
                </div>
            </section>
            @break

        @case('chapters')
            <section class="section {{ $toneClass }}" id="sec-chapters">
                <div class="wrap">
                    @include('public.partials.section-head', ['section' => $section])
                    <div class="grid-chapters">
                        @foreach($data as $chapter) @include('public.partials.chapter-card', ['chapter' => $chapter]) @endforeach
                    </div>
                </div>
            </section>
            @break

        @case('gallery')
            <section class="section {{ $toneClass }}" id="sec-gallery">
                <div class="wrap">
                    @include('public.partials.section-head', ['section' => $section])
                    <div class="slider" data-slider>
                        <button class="slider-btn prev" type="button" data-prev aria-label="Previous">{{ icon('left') }}</button>
                        <div class="slider-track" data-track>
                            @foreach($data as $image) @include('public.partials.photo', ['image' => $image]) @endforeach
                        </div>
                        <button class="slider-btn next" type="button" data-next aria-label="Next">{{ icon('right') }}</button>
                    </div>
                </div>
            </section>
            @break

        @case('videos')
            <section class="section {{ $toneClass }}" id="sec-videos">
                <div class="wrap">
                    @include('public.partials.section-head', ['section' => $section])
                    <div class="grid-videos">
                        @foreach($data as $video) @include('public.partials.video', ['video' => $video]) @endforeach
                    </div>
                </div>
            </section>
            @break

        @case('stories')
            <section class="section {{ $toneClass }}" id="sec-stories">
                <div class="wrap">
                    @include('public.partials.section-head', ['section' => $section])
                    <div class="grid-stories">
                        @foreach($data as $story) @include('public.partials.story', ['story' => $story]) @endforeach
                    </div>
                </div>
            </section>
            @break

        @case('next')
            @php $steps = array_values(array_filter(array_map('trim', preg_split('/\R/', (string) setting('pathway_steps'))))); @endphp
            <section class="section section--next" id="sec-next">
                <div class="wrap">
                    @include('public.partials.section-head', ['section' => $section])

                    @if($data->isNotEmpty())
                        <div class="next-list">
                            @foreach($data as $c)
                                <a class="next-card" href="{{ $c->public_url }}">
                                    <span class="status status--upcoming">Next chapter</span>
                                    <h3>{{ $c->title }}</h3>
                                    @if($c->place)<p class="ccard-place">{{ icon('location') }} {{ $c->place }}</p>@endif
                                    @if($c->tagline || $c->summary)<p>{{ \Illuminate\Support\Str::limit($c->tagline ?: $c->summary, 140) }}</p>@endif
                                    <span class="ccard-go">See what is planned {{ icon('arrow') }}</span>
                                </a>
                            @endforeach
                        </div>
                    @endif

                    @if(count($steps))
                        <div class="pathway">
                            @if(setting('pathway_title'))<h3>{{ setting('pathway_title') }}</h3>@endif
                            <ol>
                                @foreach($steps as $i => $step)
                                    <li><span>{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>{{ $step }}</li>
                                @endforeach
                            </ol>
                        </div>
                    @endif

                    @if(filled(setting('contact_email')) && filled(setting('cta_label')))
                        <p class="next-cta"><a class="btn btn--gold" href="mailto:{{ setting('contact_email') }}?subject={{ rawurlencode(setting('site_name')) }}">{{ setting('cta_label') }}</a></p>
                    @endif
                </div>
            </section>
            @break
    @endswitch
@endforeach
</div>
@endsection
