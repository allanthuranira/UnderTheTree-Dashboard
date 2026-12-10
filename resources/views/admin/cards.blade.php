@extends('layouts.admin')
@section('title', 'Number cards')
@section('heading', $chapter ? 'Number cards' : 'Overall numbers (home page)')

@section('content')
@include('admin.partials.tabs', ['chapter' => $chapter, 'active' => 'cards'])

<div class="note">
    @if($chapter)
        Add as many or as few cards as this chapter needs: people trained, certificates, issues addressed, scholarships, businesses supported, anything. Tick <b>Show on the home page card</b> to put a number on this chapter's summary card on the home page (the first three ticked are shown).
        Give related cards the same <b>Total key</b> (e.g. <code>people_trained</code>) so the home page can add them up across chapters.
    @else
        These cards sit at the top of the home page. Tick <b>Add up automatically</b> and enter the same <b>Total key</b> used on chapter cards: the home number then updates itself whenever a chapter number changes. Untick it to type a number by hand.
    @endif
</div>

<datalist id="metric-list">
    @foreach(\App\Models\Card::METRICS as $k => $label)<option value="{{ $k }}">{{ $label }}</option>@endforeach
</datalist>

<div class="card-grid">
@foreach($cards as $card)
    <form class="panel card-edit {{ $card->is_visible ? '' : 'is-off' }}" method="post" action="{{ route('admin.cards.update', $card) }}">
        @csrf @method('PUT')
        <div class="card-edit-head">
            <span class="swatch swatch--{{ $card->color }}">{{ icon($card->icon) }}</span>
            <strong>{{ $card->label }}</strong>
            <label class="switch sm"><input type="checkbox" name="is_visible" value="1" @checked($card->is_visible)><span></span> Visible</label>
        </div>
        @include('admin.partials.card-fields', ['card' => $card, 'chapter' => $chapter])
        <div class="btn-row">
            <button class="btn primary sm" type="submit">Save</button>
            <button class="btn bad sm" type="submit" form="del-card-{{ $card->id }}">Delete</button>
        </div>
    </form>
    <form id="del-card-{{ $card->id }}" method="post" action="{{ route('admin.cards.destroy', $card) }}" data-confirm="Remove the card “{{ $card->label }}”?">@csrf @method('DELETE')</form>
@endforeach
</div>

@if($cards->isEmpty())<p class="muted">No cards yet. Add the first one below.</p>@endif

<h2 class="mt">Add a card</h2>
<form class="panel card-edit" method="post" action="{{ admin_route('cards.store', $chapter) }}">
    @csrf
    @include('admin.partials.card-fields', ['card' => new \App\Models\Card(['color' => 'green', 'value' => '0', 'aggregate' => ! $chapter]), 'chapter' => $chapter, 'isNew' => true])
    <div class="btn-row"><button class="btn primary" type="submit">Add card</button></div>
</form>
@endsection
