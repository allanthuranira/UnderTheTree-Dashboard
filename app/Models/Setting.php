<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Throwable;

class Setting extends Model
{
    protected $primaryKey = 'key';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = ['key', 'value'];

    protected static ?array $cache = null;

    /** Every editable site text/option: label, input type, group and default. */
    public static function schema(): array
    {
        return [
            'site_name' => ['label' => 'Site name', 'type' => 'text', 'group' => 'Branding', 'default' => 'Under the Tree Series'],
            'site_org' => ['label' => 'Organisation line (under the name)', 'type' => 'text', 'group' => 'Branding', 'default' => 'Kenya School of Government'],
            'site_logo' => ['label' => 'Logo (optional, shown instead of the name)', 'type' => 'image', 'group' => 'Branding', 'default' => null],

            'hero_eyebrow' => ['label' => 'Small line above the headline', 'type' => 'text', 'group' => 'Home banner', 'default' => 'Citizen Engagement & Action'],
            'hero_title' => ['label' => 'Headline', 'type' => 'text', 'group' => 'Home banner', 'default' => 'From the Community. To Action.'],
            'hero_text' => ['label' => 'Intro text', 'type' => 'textarea', 'group' => 'Home banner', 'default' => 'The journey, results and people behind Under the Tree, one chapter at a time.'],
            'hero_image' => ['label' => 'Background photo (optional)', 'type' => 'image', 'group' => 'Home banner', 'default' => null],
            'hero_cta_primary' => ['label' => 'Primary button text', 'type' => 'text', 'group' => 'Home banner', 'default' => 'Explore the chapters'],
            'hero_cta_secondary' => ['label' => 'Secondary button text', 'type' => 'text', 'group' => 'Home banner', 'default' => 'Watch the stories'],

            'gallery_style' => ['label' => 'Gallery hover style', 'type' => 'select', 'group' => 'Gallery', 'default' => 'overlay',
                'options' => ['overlay' => 'Slide-up caption bar (recommended)', 'flip' => 'Flip card (caption on the back)']],

            'pathway_title' => ['label' => 'Partnership pathway heading', 'type' => 'text', 'group' => 'Next chapter section', 'default' => 'How support becomes visible impact'],
            'pathway_steps' => ['label' => 'Pathway steps (one per line)', 'type' => 'textarea', 'group' => 'Next chapter section', 'default' => "Partner\nContribution\nCommunity intervention\nEvidence\nFollow-up\nImpact"],
            'cta_label' => ['label' => 'Invitation button text', 'type' => 'text', 'group' => 'Next chapter section', 'default' => 'Walk with the Series'],
            'contact_email' => ['label' => 'Contact email for the invitation button (button hidden if empty)', 'type' => 'text', 'group' => 'Next chapter section', 'default' => ''],

            'footer_text' => ['label' => 'Footer line', 'type' => 'text', 'group' => 'Footer', 'default' => 'Real conversations. Real communities. Real solutions.'],
        ];
    }

    public static function values(): array
    {
        try {
            return static::$cache ??= static::query()->pluck('value', 'key')->all();
        } catch (Throwable) {
            return []; // tables not migrated yet
        }
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $values = static::values();
        if (array_key_exists($key, $values)) {
            return $values[$key];
        }

        return $default ?? (static::schema()[$key]['default'] ?? null);
    }

    public static function put(string $key, ?string $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        static::$cache = null;
    }
}
