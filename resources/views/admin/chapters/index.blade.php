@extends('layouts.admin')
@section('title', 'Chapters')
@section('heading', 'Chapters')

@section('content')
<div class="head-row">
    <p class="muted">Each chapter is one outreach (a town and campus). The order here is the order on the public site.</p>
    <a class="btn primary" href="{{ route('admin.chapters.create') }}">+ New chapter</a>
</div>
@include('admin.partials.chapter-table', ['chapters' => $chapters])
@endsection
