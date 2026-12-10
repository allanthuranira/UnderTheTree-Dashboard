<div class="cols" data-video-form>
    <label class="span2">Title <span class="req">*</span>
        <input name="title" value="{{ old('title', $video->title) }}" required maxlength="160" placeholder="Voices of Ganze">
    </label>
    <label class="span2">Description
        <textarea name="description" rows="3" maxlength="1500">{{ old('description', $video->description) }}</textarea>
    </label>
    <label>Where is the video?
        <select name="source_type" data-source>
            <option value="upload" @selected($video->source_type === 'upload')>Upload a file</option>
            <option value="link" @selected($video->source_type === 'link')>YouTube / Vimeo / direct link</option>
        </select>
    </label>
    <label>Length (optional)
        <input name="duration" value="{{ old('duration', $video->duration) }}" maxlength="20" placeholder="12:40">
    </label>
    <label class="span2" data-show-for="upload">Video file
        <input type="file" name="video" accept="video/mp4,video/webm,video/quicktime,video/x-m4v">
        @if(! ($isNew ?? true) && $video->file_path)<small>Current file: {{ basename($video->file_path) }}. Choose a new file only to replace it.</small>@endif
    </label>
    <label class="span2" data-show-for="link">Video link
        <input type="url" name="url" value="{{ old('url', $video->url) }}" maxlength="1000" placeholder="https://www.youtube.com/watch?v=…">
    </label>
    <label class="span2">Cover image (optional)
        <input type="file" name="poster" accept="image/*">
        @if(! ($isNew ?? true) && $video->poster_path)
            <span class="inline"><img class="mini" src="{{ media_url($video->poster_path) }}" alt=""><span class="check"><input type="checkbox" name="remove_poster" value="1"> Remove cover</span></span>
        @endif
    </label>
    <div class="span2 toggles">
        <label class="switch"><input type="checkbox" name="show_on_home" value="1" @checked(old('show_on_home', $video->show_on_home))><span></span> Show on the home page</label>
        @unless($isNew ?? true)
            <label class="switch"><input type="checkbox" name="is_visible" value="1" @checked($video->is_visible)><span></span> Visible on the chapter page</label>
            <label class="pos-l">Position <input type="number" class="pos" name="sort_order" min="0" max="9999" value="{{ $video->sort_order }}"></label>
        @endunless
    </div>
</div>
