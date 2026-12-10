@extends('layouts.admin')
@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
<div class="grid-2">
    <section class="panel">
        <h2>Home page</h2>
        <p class="muted">The master page that summarises every chapter.</p>
        <div class="btn-row">
            <a class="btn primary" href="{{ route('admin.home.cards') }}">Overall numbers</a>
            <a class="btn" href="{{ route('admin.home.layout') }}">Layout &amp; headings</a>
            <a class="btn" href="{{ route('admin.settings') }}">Banner &amp; texts</a>
        </div>
    </section>
    <section class="panel">
        <h2>Quick start</h2>
        <ol class="steps">
            <li>Open a chapter and fill in its <b>Details</b> and <b>Number cards</b>.</li>
            <li>Upload <b>photos</b> (captions optional) and <b>videos</b>.</li>
            <li>Tick <b>Show on home page</b> for the photos, videos and stories that should appear on the master page.</li>
            <li>Use <b>Page layout</b> to hide, rename or reorder sections.</li>
        </ol>
    </section>
</div>

<div class="head-row">
    <h2>Chapters</h2>
    <a class="btn primary" href="{{ route('admin.chapters.create') }}">+ New chapter</a>
</div>
@include('admin.partials.chapter-table', ['chapters' => $chapters])
@endsection
