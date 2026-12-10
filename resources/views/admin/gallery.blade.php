@extends('layouts.admin')
@section('title', 'Gallery · '.$chapter->title)
@section('heading', 'Photo gallery')

@section('content')
@include('admin.partials.tabs', ['chapter' => $chapter, 'active' => 'gallery'])

<form class="panel form" method="post" enctype="multipart/form-data" action="{{ route('admin.chapter.gallery.store', $chapter) }}">
    @csrf
    <h2>Upload photos</h2>
    <div class="cols">
        <label class="span2">Choose one or many photos
            <input type="file" name="images[]" accept="image/*" multiple required data-preview>
            <small>JPG, PNG, WebP or GIF, up to 12 MB each.</small>
        </label>
        <div class="span2 preview" data-preview-box></div>
        <label class="span2">Caption (optional)
            <input name="caption" maxlength="200" placeholder="Leave empty: the chapter name is shown automatically">
            <small>Applied to every photo in this batch. You can edit each caption below afterwards.</small>
        </label>
        <label class="switch span2"><input type="checkbox" name="show_on_home" value="1" checked><span></span> Allow these photos on the home page gallery</label>
    </div>
    <div class="btn-row"><button class="btn primary" type="submit">Upload</button></div>
</form>

<h2 class="mt">{{ $images->count() }} photo{{ $images->count() === 1 ? '' : 's' }} in this chapter</h2>
<div class="photo-admin">
@foreach($images as $img)
    <div class="panel photo-edit {{ $img->is_visible ? '' : 'is-off' }}">
        <img src="{{ $img->url }}" alt="" loading="lazy">
        <form method="post" action="{{ route('admin.images.update', $img) }}">
            @csrf @method('PUT')
            <label>Caption<input name="caption" value="{{ $img->caption }}" maxlength="200" placeholder="(optional)"></label>
            <div class="inline">
                <label class="switch sm"><input type="checkbox" name="is_visible" value="1" @checked($img->is_visible)><span></span> Visible</label>
                <label class="switch sm"><input type="checkbox" name="show_on_home" value="1" @checked($img->show_on_home)><span></span> On home</label>
                <label class="pos-l">Pos.<input type="number" class="pos" name="sort_order" min="0" max="9999" value="{{ $img->sort_order }}"></label>
            </div>
            <div class="btn-row">
                <button class="btn primary sm" type="submit">Save</button>
                <button class="btn bad sm" type="submit" form="del-img-{{ $img->id }}">Delete</button>
            </div>
        </form>
        <form id="del-img-{{ $img->id }}" method="post" action="{{ route('admin.images.destroy', $img) }}" data-confirm="Delete this photo permanently?">@csrf @method('DELETE')</form>
    </div>
@endforeach
</div>
@endsection
