<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Card;
use App\Models\Chapter;
use App\Support\Icons;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CardController extends Controller
{
    /** Home page cards when no chapter is in the URL, otherwise that chapter's cards. */
    public function index(Request $request)
    {
        $chapter = $request->route('chapter');
        $cards = Card::where('chapter_id', $chapter?->id)->ordered()->get();

        return view('admin.cards', compact('chapter', 'cards'));
    }

    public function store(Request $request): RedirectResponse
    {
        /** @var Chapter|null $chapter */
        $chapter = $request->route('chapter');
        $data = $this->validated($request);
        $data['chapter_id'] = $chapter?->id;
        $data['sort_order'] = (Card::where('chapter_id', $chapter?->id)->max('sort_order') ?? 0) + 1;
        $data['is_visible'] = true;
        Card::create($data);

        return back()->with('status', 'Card added.');
    }

    public function update(Request $request, Card $card): RedirectResponse
    {
        $data = $this->validated($request);
        $data['is_visible'] = $request->boolean('is_visible');
        $data['sort_order'] = (int) $request->input('sort_order', $card->sort_order);
        $card->update($data);

        return back()->with('status', 'Card saved.');
    }

    public function destroy(Card $card): RedirectResponse
    {
        $card->delete();

        return back()->with('status', 'Card removed.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'label' => 'required|string|max:120',
            'value' => 'required|string|max:30',
            'suffix' => 'nullable|string|max:20',
            'icon' => ['nullable', Rule::in(Icons::choices())],
            'description' => 'nullable|string|max:255',
            'color' => ['required', Rule::in(array_keys(Card::COLORS))],
            'metric_key' => ['nullable', 'string', 'max:60', 'regex:/^[a-z0-9_]+$/'],
        ]);

        $data['aggregate'] = $request->boolean('aggregate');
        $data['show_in_summary'] = $request->boolean('show_in_summary');

        return $data;
    }
}
