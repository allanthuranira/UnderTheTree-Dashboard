@extends('layouts.public')

@section('title', $chapter->title.' · '.setting('site_name'))
@section('description', $chapter->summary ?: $chapter->tagline)
@if($chapter->cover_url)
    @section('og_image', $chapter->cover_url)
@endif
@section('body_class', 'page-chapter')

@section('content')
<section class="chap-hero" @if($chapter->cover_url) style="--hero-img:url('{{ $chapter->cover_url }}')" @endif>
    <div class="hero-sun" aria-hidden="true"></div>
    <div class="wrap hero-in">
        <p class="crumbs"><a href="{{ route('home') }}">Under the Tree</a> <span>/</span> Chapter</p>
        <span class="status status--{{ $chapter->status }}">{{ \App\Models\Chapter::STATUSES[$chapter->status] ?? $chapter->status }}</span>
        <h1>{{ $chapter->title }}</h1>
        @if($chapter->tagline)<p class="lead">{{ $chapter->tagline }}</p>@endif
        <ul class="meta">
            @if($chapter->place)<li>{{ icon('location') }} {{ $chapter->place }}</li>@endif
            @if($chapter->campus)<li>{{ icon('book') }} {{ $chapter->campus }}</li>@endif
            @if($chapter->event_date)<li>{{ icon('calendar') }} {{ $chapter->event_date->format('j F Y') }}</li>@endif
        </ul>
    </div>
</section>

<div class="page-sections">
@php $tone = 0; @endphp

@if($chapter->summary && ! $blocks->contains(fn ($b) => $b['section']->key === 'about'))
    <section class="section tone-a"><div class="wrap narrow"><div class="prose lede">{{ paragraphs($chapter->summary) }}</div></div></section>
    @php $tone = 1; @endphp
@endif

@foreach($blocks as $block)
    @php
        $section = $block['section'];
        $data = $block['data'];
        $tone++;
        $toneClass = $tone % 2 ? 'tone-a' : 'tone-b';
    @endphp

    @switch($section->key)

        @case('about')
            <section class="section {{ $toneClass }}" id="sec-about">
                <div class="wrap narrow">
                    @include('public.partials.section-head', ['section' => $section])
                    @if($chapter->summary)<div class="prose lede">{{ paragraphs($chapter->summary) }}</div>@endif
                    <div class="prose">{{ paragraphs($data->first()) }}</div>
                </div>
            </section>
            @break

        @case('cards')
            <section class="section {{ $toneClass }}" id="sec-cards">
                <div class="wrap">
                    @include('public.partials.section-head', ['section' => $section])
                    <div class="stats">
                        @foreach($data as $card) @include('public.partials.stat', ['card' => $card]) @endforeach
                    </div>
                </div>
            </section>
            @break

        @case('gallery')
            <section class="section {{ $toneClass }}" id="sec-gallery">
                <div class="wrap">
                    @include('public.partials.section-head', ['section' => $section])
                    <div class="grid-photos">
                        @foreach($data as $image) @include('public.partials.photo', ['image' => $image]) @endforeach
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
    @endswitch
@endforeach

@if($blocks->isEmpty() && ! $chapter->summary)
    <section class="section tone-a"><div class="wrap narrow"><div class="prose lede"><p>This chapter's story is being prepared. Please check back soon.</p></div></div></section>
@endif

@if($others->isNotEmpty())
    <section class="section section--more">
        <div class="wrap">
            <div class="sec-head"><h2>Continue the journey</h2></div>
            <div class="more-list">
                @foreach($others as $o)
                    <a href="{{ $o->public_url }}"><span>{{ $o->title }}</span>{{ icon('arrow') }}</a>
                @endforeach
            </div>
        </div>
    </section>
@endif
</div>
@endsection
