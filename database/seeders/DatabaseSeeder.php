<?php

namespace Database\Seeders;

use App\Models\Card;
use App\Models\Chapter;
use App\Models\PageSection;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // First administrator (credentials come from .env; change the password after signing in).
        User::firstOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@ksg.ac.ke')],
            ['name' => env('ADMIN_NAME', 'KSG Administrator'), 'password' => env('ADMIN_PASSWORD', 'ChangeMe-2026')]
        );

        PageSection::seedDefaults(null);

        if (Chapter::count() > 0) {
            return; // never overwrite real content on a re-seed
        }

        // Starter chapters. Every title, number and text is editable in the admin.
        // Numbers start at 0 on purpose: enter the real figures for each chapter.
        $chapters = [
            ['title' => 'Isiolo I', 'location' => 'Oldonyiro', 'county' => 'Isiolo', 'status' => 'completed',
                'tagline' => 'Launch · community priorities · partnerships'],
            ['title' => 'Isiolo II', 'location' => 'Isiolo', 'county' => 'Isiolo', 'status' => 'completed',
                'tagline' => 'Follow-up · progress · emerging needs'],
            ['title' => 'Nandi', 'location' => null, 'county' => 'Nandi', 'status' => 'completed',
                'tagline' => 'New community · new priorities · new partners'],
            ['title' => 'Chini ya Mnazi', 'location' => 'Ganze', 'county' => 'Kilifi', 'status' => 'completed',
                'tagline' => 'Under the coconut tree: the story of Ganze'],
            ['title' => 'Narok', 'location' => null, 'county' => 'Narok', 'status' => 'upcoming',
                'tagline' => 'The conversation travels on'],
        ];

        foreach ($chapters as $i => $data) {
            $chapter = Chapter::create($data + ['slug' => \Illuminate\Support\Str::slug($data['title']), 'sort_order' => $i + 1, 'is_published' => true, 'show_on_home' => true]);
            if ($chapter->status !== 'upcoming') {
                Card::seedDefaultsFor($chapter->id);
            }
        }

        // Home page overall numbers: they add up the chapter cards automatically.
        $home = [
            ['Chapters held', 'chapters_completed', 'calendar', 'dark'],
            ['People trained', 'people_trained', 'users', 'green'],
            ['Certificates issued', 'certificates_issued', 'certificate', 'gold'],
            ['Pressing issues addressed', 'issues_addressed', 'issue', 'light'],
            ['Scholarships offered', 'scholarships_offered', 'scholarship', 'sand'],
        ];
        foreach ($home as $i => [$label, $metric, $icon, $color]) {
            Card::create([
                'chapter_id' => null, 'label' => $label, 'value' => '0', 'metric_key' => $metric,
                'icon' => $icon, 'color' => $color, 'aggregate' => true, 'sort_order' => $i + 1,
            ]);
        }
    }
}
