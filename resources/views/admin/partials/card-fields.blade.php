@php $p = ($isNew ?? false) ? 'new' : $card->id; @endphp
<div class="cols tight">
    <label class="span2">Label
        <input name="label" value="{{ old('label', $card->label) }}" required maxlength="120" placeholder="People trained">
    </label>
    <label>Number
        <input name="value" value="{{ old('value', $card->value) }}" required maxlength="30" placeholder="1,200">
        @if(! $chapter)<small>Ignored while “add up automatically” is on.</small>@endif
    </label>
    <label>After the number
        <input name="suffix" value="{{ old('suffix', $card->suffix) }}" maxlength="20" placeholder="+  or  %">
    </label>
    <label>Icon
        <select name="icon">
            <option value="">(none)</option>
            @foreach(\App\Support\Icons::choices() as $i)
                <option value="{{ $i }}" @selected($card->icon === $i)>{{ ucfirst($i) }}</option>
            @endforeach
        </select>
    </label>
    <label>Colour
        <select name="color">
            @foreach(\App\Models\Card::COLORS as $k => $l)
                <option value="{{ $k }}" @selected($card->color === $k)>{{ $l }}</option>
            @endforeach
        </select>
    </label>
    <label class="span2">Small description (optional)
        <input name="description" value="{{ old('description', $card->description) }}" maxlength="255">
    </label>
    <label>Total key
        <input name="metric_key" list="metric-list" value="{{ old('metric_key', $card->metric_key) }}" maxlength="60" pattern="[a-z0-9_]+" placeholder="people_trained">
    </label>
    @if($chapter)
        <label class="switch"><input type="checkbox" name="show_in_summary" value="1" @checked($card->show_in_summary)><span></span> Show on the home page card</label>
    @else
        <label class="switch"><input type="checkbox" name="aggregate" value="1" @checked($card->aggregate)><span></span> Add up automatically</label>
    @endif
    @unless($isNew ?? false)
        <label>Position
            <input type="number" name="sort_order" min="0" max="9999" value="{{ $card->sort_order }}">
        </label>
    @endunless
</div>
