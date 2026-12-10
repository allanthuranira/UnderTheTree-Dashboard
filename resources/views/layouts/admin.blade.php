<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>@yield('title', 'Admin') · {{ setting('site_name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
<div class="shell">
    <aside class="side" id="side">
        <a class="side-brand" href="{{ route('admin.dashboard') }}">
            <span class="dot">{{ icon('leaf') }}</span>
            <span><strong>Story Hub</strong><small>Admin</small></span>
        </a>
        <nav>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'on' : '' }}">Dashboard</a>

            <p class="side-h">Home page</p>
            <a href="{{ route('admin.home.cards') }}" class="{{ request()->routeIs('admin.home.cards') ? 'on' : '' }}">Overall numbers</a>
            <a href="{{ route('admin.home.layout') }}" class="{{ request()->routeIs('admin.home.layout') ? 'on' : '' }}">Layout &amp; headings</a>

            <p class="side-h">Chapters</p>
            <a href="{{ route('admin.chapters.index') }}" class="{{ request()->routeIs('admin.chapters.index') ? 'on' : '' }}">All chapters</a>
            @foreach(\App\Models\Chapter::ordered()->get(['id', 'title']) as $c)
                <a class="sub {{ request()->route('chapter')?->id === $c->id ? 'on' : '' }}" href="{{ route('admin.chapters.edit', $c) }}">{{ $c->title }}</a>
            @endforeach
            <a class="sub add" href="{{ route('admin.chapters.create') }}">+ New chapter</a>

            <p class="side-h">Site</p>
            <a href="{{ route('admin.settings') }}" class="{{ request()->routeIs('admin.settings') ? 'on' : '' }}">Site texts &amp; banner</a>
            <a href="{{ route('admin.account') }}" class="{{ request()->routeIs('admin.account') ? 'on' : '' }}">My account</a>
        </nav>
        <div class="side-foot">
            <a href="{{ route('home') }}" target="_blank" rel="noopener">View public site ↗</a>
            <form method="post" action="{{ route('admin.logout') }}">@csrf<button type="submit">Sign out</button></form>
        </div>
    </aside>

    <div class="main">
        <header class="topbar">
            <button class="burger" type="button" data-side-toggle aria-label="Menu">☰</button>
            <h1>@yield('heading', 'Admin')</h1>
            <span class="who">{{ auth()->user()->name }}</span>
        </header>

        <div class="content">
            @if(session('status'))<div class="flash ok" role="status">{{ session('status') }}</div>@endif
            @if($errors->any())
                <div class="flash bad" role="alert">
                    <strong>Please fix the following:</strong>
                    <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif
            @yield('content')
        </div>
    </div>
</div>
<script src="{{ asset('js/admin.js') }}" defer></script>
</body>
</html>
