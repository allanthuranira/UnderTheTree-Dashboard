<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // One row per outreach "chapter" (e.g. Isiolo I, Nandi, Chini ya Mnazi - Ganze).
        Schema::create('chapters', function (Blueprint $table) {
            $table->id();
            $table->string('title');                       // fully editable display title
            $table->string('slug')->unique();
            $table->string('tagline')->nullable();
            $table->string('location')->nullable();        // town / community
            $table->string('county')->nullable();
            $table->string('campus')->nullable();
            $table->string('status')->default('completed'); // completed | ongoing | upcoming
            $table->date('event_date')->nullable();
            $table->text('summary')->nullable();
            $table->longText('body')->nullable();          // the written story of the chapter
            $table->string('cover_image')->nullable();
            $table->boolean('is_published')->default(true);
            $table->boolean('show_on_home')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // Page sections: chapter_id NULL = home page. Toggle / rename / reorder to reshape a page.
        Schema::create('page_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chapter_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('key');
            $table->string('title')->nullable();
            $table->string('subtitle', 500)->nullable();
            $table->string('nav_label')->nullable();
            $table->unsignedInteger('item_limit')->nullable();
            $table->boolean('is_visible')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // Number / stat cards. chapter_id NULL = overall (home page) card.
        Schema::create('cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chapter_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('label');
            $table->string('value')->default('0');
            $table->string('suffix')->nullable();
            $table->string('icon')->nullable();
            $table->string('description')->nullable();
            $table->string('color')->default('green');
            $table->string('metric_key')->nullable();      // groups cards so the home page can add them up
            $table->boolean('aggregate')->default(false);  // home cards only: value = sum across chapters
            $table->boolean('show_in_summary')->default(false); // show on the chapter's card on the home page
            $table->boolean('is_visible')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('gallery_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chapter_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->string('caption')->nullable();
            $table->boolean('show_on_home')->default(true);
            $table->boolean('is_visible')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('videos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chapter_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('source_type')->default('upload'); // upload | link (YouTube / Vimeo / direct URL)
            $table->string('file_path')->nullable();
            $table->string('url', 1000)->nullable();
            $table->string('poster_path')->nullable();
            $table->string('duration')->nullable();
            $table->boolean('show_on_home')->default(false);
            $table->boolean('is_visible')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('stories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chapter_id')->constrained()->cascadeOnDelete();
            $table->string('kind')->default('testimonial'); // testimonial | story
            $table->string('title')->nullable();
            $table->string('author')->nullable();
            $table->string('role')->nullable();
            $table->longText('body');
            $table->string('photo_path')->nullable();
            $table->boolean('show_on_home')->default(false);
            $table->boolean('is_visible')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->text('value')->nullable();
        });
    }

    public function down(): void
    {
        foreach (['settings', 'stories', 'videos', 'gallery_images', 'cards', 'page_sections', 'chapters'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
