@extends('layouts.admin')
@section('title', 'Page layout')
@section('heading', 'Page layout & headings')

@section('content')
@include('admin.partials.tabs', ['chapter' => $chapter, 'active' => 'layout'])

<div class="note">
    Switch sections on or off, drag the handle (or change the position number) to reorder, and rewrite any heading. The public page re-flows by itself: nothing is left blank, and the alternating background colours re-balance.
    @unless($chapter) The home page stays light by design: each list below can be limited to a few items. @endunless
</div>

<form method="post" action="{{ admin_route('layout.update', $chapter) }}" data-sortable>
    @csrf @method('PUT')
    <div class="sections">
    @foreach($sections as $s)
        <div class="panel section-row {{ $s->is_visible ? '' : 'is-off' }}" draggable="true" data-row>
            <div class="sr-head">
                <span class="grip" title="Drag to reorder">⋮⋮</span>
                <strong>{{ $s->label }}</strong>
                <label class="switch sm"><input type="checkbox" name="sections[{{ $s->id }}][is_visible]" value="1" @checked($s->is_visible)><span></span> Show</label>
                <input class="pos" type="number" min="0" max="999" name="sections[{{ $s->id }}][sort_order]" value="{{ $s->sort_order }}" data-order title="Position">
            </div>
            <div class="cols tight">
                <label class="span2">Heading<input name="sections[{{ $s->id }}][title]" value="{{ $s->title }}" maxlength="150"></label>
                <label class="span2">Sub-heading<input name="sections[{{ $s->id }}][subtitle]" value="{{ $s->subtitle }}" maxlength="500"></label>
                <label>Menu link text<input name="sections[{{ $s->id }}][nav_label]" value="{{ $s->nav_label }}" maxlength="40" placeholder="(none = not in menu)"></label>
                @if(in_array($s->key, ['gallery', 'videos', 'stories']))
                    <label>Show at most<input type="number" min="1" max="60" name="sections[{{ $s->id }}][item_limit]" value="{{ $s->item_limit }}" placeholder="all"></label>
                @endif
            </div>
        </div>
    @endforeach
    </div>
    <div class="btn-row"><button class="btn primary" type="submit">Save layout</button></div>
</form>
@endsection
