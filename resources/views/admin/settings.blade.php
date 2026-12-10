@extends('layouts.admin')
@section('title', 'Site texts')
@section('heading', 'Site texts & home banner')

@section('content')
<div class="note">Every fixed piece of wording on the public site lives here: the banner, the partnership pathway, the footer. Clear a box to hide that text.</div>

<form class="form" method="post" enctype="multipart/form-data" action="{{ route('admin.settings.update') }}">
    @csrf @method('PUT')
    @foreach($groups as $group => $fields)
        <section class="panel">
            <h2>{{ $group }}</h2>
            <div class="cols">
            @foreach($fields as $key => $def)
                @php $val = old($key, setting($key)); @endphp
                <label class="{{ in_array($def['type'], ['textarea', 'image']) ? 'span2' : '' }}">{{ $def['label'] }}
                    @switch($def['type'])
                        @case('textarea')
                            <textarea name="{{ $key }}" rows="4" maxlength="2000">{{ $val }}</textarea>
                            @break
                        @case('select')
                            <select name="{{ $key }}">
                                @foreach($def['options'] as $ok => $ol)<option value="{{ $ok }}" @selected($val === $ok)>{{ $ol }}</option>@endforeach
                            </select>
                            @break
                        @case('image')
                            <input type="file" name="{{ $key }}" accept="image/*">
                            @if($val)
                                <span class="inline"><img class="mini" src="{{ media_url($val) }}" alt=""><span class="check"><input type="checkbox" name="remove_{{ $key }}" value="1"> Remove</span></span>
                            @endif
                            @break
                        @default
                            <input name="{{ $key }}" value="{{ $val }}" maxlength="300">
                    @endswitch
                </label>
            @endforeach
            </div>
        </section>
    @endforeach
    <div class="btn-row"><button class="btn primary" type="submit">Save all texts</button></div>
</form>
@endsection
