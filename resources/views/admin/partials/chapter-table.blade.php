<div class="table-wrap">
<table class="table">
    <thead><tr><th>Chapter</th><th>Status</th><th>Cards</th><th>Photos</th><th>Videos</th><th>Stories</th><th>Live</th><th></th></tr></thead>
    <tbody>
    @forelse($chapters as $c)
        <tr>
            <td data-l="Chapter"><a class="strong" href="{{ route('admin.chapters.edit', $c) }}">{{ $c->title }}</a><small class="muted block">{{ $c->place }}</small></td>
            <td data-l="Status"><span class="pill pill--{{ $c->status }}">{{ \App\Models\Chapter::STATUSES[$c->status] ?? $c->status }}</span></td>
            <td data-l="Cards"><a href="{{ route('admin.chapter.cards', $c) }}">{{ $c->cards_count }}</a></td>
            <td data-l="Photos"><a href="{{ route('admin.chapter.gallery', $c) }}">{{ $c->images_count }}</a></td>
            <td data-l="Videos"><a href="{{ route('admin.chapter.videos', $c) }}">{{ $c->videos_count }}</a></td>
            <td data-l="Stories"><a href="{{ route('admin.chapter.stories', $c) }}">{{ $c->stories_count }}</a></td>
            <td data-l="Live">{{ $c->is_published ? 'Published' : 'Hidden' }}{{ $c->is_published && ! $c->show_on_home ? ' · not on home' : '' }}</td>
            <td class="right"><a class="btn sm" href="{{ route('admin.chapters.edit', $c) }}">Manage</a></td>
        </tr>
    @empty
        <tr><td colspan="8" class="muted">No chapters yet.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
