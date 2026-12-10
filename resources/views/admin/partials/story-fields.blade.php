<div class="cols">
    <label>Type
        <select name="kind">
            @foreach(\App\Models\Story::KINDS as $k => $l)<option value="{{ $k }}" @selected($story->kind === $k)>{{ $l }}</option>@endforeach
        </select>
    </label>
    <label>Title (optional)
        <input name="title" value="{{ old('title', $story->title) }}" maxlength="160">
    </label>
    <label>Name of the person
        <input name="author" value="{{ old('author', $story->author) }}" maxlength="120" placeholder="Fatuma A.">
    </label>
    <label>Role / where from
        <input name="role" value="{{ old('role', $story->role) }}" maxlength="160" placeholder="Youth leader, Ganze">
    </label>
    <label class="span2">Text <span class="req">*</span>
        <textarea name="body" rows="7" required>{{ old('body', $story->body) }}</textarea>
    </label>
    <label class="span2">Photo of the person (optional)
        <input type="file" name="photo" accept="image/*">
        @if(! ($isNew ?? true) && $story->photo_url)
            <span class="inline"><img class="mini round" src="{{ $story->photo_url }}" alt=""><span class="check"><input type="checkbox" name="remove_photo" value="1"> Remove photo</span></span>
        @endif
    </label>
    <div class="span2 toggles">
        <label class="switch"><input type="checkbox" name="show_on_home" value="1" @checked(old('show_on_home', $story->show_on_home))><span></span> Show on the home page</label>
        @unless($isNew ?? true)
            <label class="switch"><input type="checkbox" name="is_visible" value="1" @checked($story->is_visible)><span></span> Visible on the chapter page</label>
            <label class="pos-l">Position <input type="number" class="pos" name="sort_order" min="0" max="9999" value="{{ $story->sort_order }}"></label>
        @endunless
    </div>
</div>
