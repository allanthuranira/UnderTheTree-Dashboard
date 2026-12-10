<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', setting('site_name'))</title>
    <meta name="description" content="@yield('description', setting('hero_text'))">
    <meta property="og:title" content="@yield('title', setting('site_name'))">
    <meta property="og:description" content="@yield('description', setting('hero_text'))">
    @hasSection('og_image')
        <meta property="og:image" content="@yield('og_image')">
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="@yield('body_class')" data-gallery-style="{{ setting('gallery_style', 'overlay') }}">

<header class="site-header" id="top">
    <div class="wrap header-in">
        <a class="brand" href="{{ route('home') }}">
            @if(setting('site_logo'))
                <img src="{{ media_url(setting('site_logo')) }}" alt="{{ setting('site_name') }}">
            @else
                <span class="brand-mark" aria-hidden="true">{{ icon('leaf') }}</span>
                <span class="brand-text"><strong>{{ setting('site_name') }}</strong><small>{{ setting('site_org') }}</small></span>
            @endif
        </a>

        <button class="nav-toggle" type="button" aria-label="Menu" aria-expanded="false" data-nav-toggle><span></span><span></span><span></span></button>

        <nav class="nav" data-nav>
            @if(request()->routeIs('chapters.show'))
                <a href="{{ route('home') }}">Home</a>
            @endif
            @foreach(($navLinks ?? []) as $label => $href)
                <a href="{{ request()->routeIs('home') ? $href : route('home').$href }}">{{ $label }}</a>
            @endforeach
            @if($navChapters->isNotEmpty())
                <details class="dd">
                    <summary>Chapters</summary>
                    <div class="dd-menu">
                        @foreach($navChapters as $c)
                            <a href="{{ route('chapters.show', ['slug' => $c->slug]) }}">
                                {{ $c->title }}
                                @if($c->status === 'upcoming') <em>upcoming</em> @endif
                            </a>
                        @endforeach
                    </div>
                </details>
            @endif
        </nav>
    </div>
</header>

<main>
    @yield('content')
</main>

<footer class="site-footer">
    <div class="wrap foot-in">
        <div>
            <strong>{{ setting('site_name') }}</strong>
            <p>{{ setting('footer_text') }}</p>
        </div>
        <div class="foot-meta">
            <span>{{ setting('site_org') }}</span>
            <a href="#top">Back to top ↑</a>
            <a class="foot-admin" href="{{ route('admin.login') }}">Staff sign in</a>
        </div>
    </div>
</footer>

{{-- Shared pop-ups, filled by public/js/app.js --}}
<div class="modal" id="lightbox" hidden aria-modal="true" role="dialog" aria-label="Photo viewer">
    <button class="modal-close" data-close aria-label="Close">{{ icon('close') }}</button>
    <button class="lb-nav lb-prev" data-lb-prev aria-label="Previous photo">{{ icon('left') }}</button>
    <figure class="lb-fig">
        <img alt="" data-lb-img>
        <figcaption><span class="chip" data-lb-chapter></span> <span data-lb-caption></span></figcaption>
    </figure>
    <button class="lb-nav lb-next" data-lb-next aria-label="Next photo">{{ icon('right') }}</button>
</div>

<div class="modal" id="video-modal" hidden aria-modal="true" role="dialog" aria-label="Video player">
    <button class="modal-close" data-close aria-label="Close">{{ icon('close') }}</button>
    <div class="vm-box">
        <div class="vm-stage" data-vm-stage></div>
        <div class="vm-info"><span class="chip" data-vm-chapter></span><h3 data-vm-title></h3><p data-vm-desc></p></div>
    </div>
</div>

<div class="modal" id="story-modal" hidden aria-modal="true" role="dialog" aria-label="Story">
    <button class="modal-close" data-close aria-label="Close">{{ icon('close') }}</button>
    <article class="sm-box">
        <span class="chip" data-sm-chapter></span>
        <h3 data-sm-title></h3>
        <p class="sm-by" data-sm-by></p>
        <div class="prose" data-sm-body></div>
    </article>
</div>

<script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
