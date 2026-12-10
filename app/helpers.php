<?php

use App\Models\Setting;

if (! function_exists('setting')) {
    /** Editable site text / option (Admin > Site texts). */
    function setting(string $key, mixed $default = null): mixed
    {
        return Setting::get($key, $default);
    }
}

if (! function_exists('media_url')) {
    /** Public URL for a file stored on the "public" disk. */
    function media_url(?string $path): ?string
    {
        return $path ? asset('storage/'.ltrim($path, '/')) : null;
    }
}

if (! function_exists('icon')) {
    function icon(?string $name, string $class = 'ic'): Illuminate\Support\HtmlString
    {
        return App\Support\Icons::svg($name, $class);
    }
}

if (! function_exists('admin_route')) {
    /** Route helper for screens shared by the home page (no chapter) and a chapter. */
    function admin_route(string $name, ?App\Models\Chapter $chapter = null): string
    {
        return $chapter ? route("admin.chapter.$name", $chapter) : route("admin.home.$name");
    }
}

if (! function_exists('paragraphs')) {
    /** Plain text -> safe <p> blocks (blank line = new paragraph, single line break kept). */
    function paragraphs(?string $text): Illuminate\Support\HtmlString
    {
        $blocks = preg_split('/\R{2,}/', trim((string) $text)) ?: [];
        $html = collect($blocks)->filter(fn ($b) => trim($b) !== '')
            ->map(fn ($b) => '<p>'.nl2br(e(trim($b))).'</p>')->implode('');

        return new Illuminate\Support\HtmlString($html);
    }
}
