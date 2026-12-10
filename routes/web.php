<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PublicChapterController;
use Illuminate\Support\Facades\Route;

/* ------------------------------ Public site ------------------------------ */
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/chapters/{slug}', [PublicChapterController::class, 'show'])->name('chapters.show');

/* ------------------------------ Admin ------------------------------------ */
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [Admin\AuthController::class, 'showLogin'])->name('login');
        Route::post('login', [Admin\AuthController::class, 'login'])->name('login.attempt');
    });

    Route::middleware('auth')->group(function () {
        Route::post('logout', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::get('settings', [Admin\SettingController::class, 'edit'])->name('settings');
        Route::put('settings', [Admin\SettingController::class, 'update'])->name('settings.update');
        Route::get('account', [Admin\AccountController::class, 'edit'])->name('account');
        Route::put('account', [Admin\AccountController::class, 'update'])->name('account.update');

        Route::resource('chapters', Admin\ChapterController::class)->except('show');

        // Screens shared by the home page (no chapter) and every chapter.
        $shared = function (string $prefix, string $as) {
            Route::get("$prefix/cards", [Admin\CardController::class, 'index'])->name("$as.cards");
            Route::post("$prefix/cards", [Admin\CardController::class, 'store'])->name("$as.cards.store");
            Route::get("$prefix/layout", [Admin\SectionController::class, 'edit'])->name("$as.layout");
            Route::put("$prefix/layout", [Admin\SectionController::class, 'update'])->name("$as.layout.update");
        };
        $shared('home', 'home');
        $shared('chapters/{chapter}', 'chapter');

        Route::put('cards/{card}', [Admin\CardController::class, 'update'])->name('cards.update');
        Route::delete('cards/{card}', [Admin\CardController::class, 'destroy'])->name('cards.destroy');

        // Chapter-only media and writing.
        Route::prefix('chapters/{chapter}')->group(function () {
            Route::get('gallery', [Admin\ImageController::class, 'index'])->name('chapter.gallery');
            Route::post('gallery', [Admin\ImageController::class, 'store'])->name('chapter.gallery.store');
            Route::get('videos', [Admin\VideoController::class, 'index'])->name('chapter.videos');
            Route::post('videos', [Admin\VideoController::class, 'store'])->name('chapter.videos.store');
            Route::get('stories', [Admin\StoryController::class, 'index'])->name('chapter.stories');
            Route::post('stories', [Admin\StoryController::class, 'store'])->name('chapter.stories.store');
        });

        Route::put('images/{image}', [Admin\ImageController::class, 'update'])->name('images.update');
        Route::delete('images/{image}', [Admin\ImageController::class, 'destroy'])->name('images.destroy');
        Route::put('videos/{video}', [Admin\VideoController::class, 'update'])->name('videos.update');
        Route::delete('videos/{video}', [Admin\VideoController::class, 'destroy'])->name('videos.destroy');
        Route::put('stories/{story}', [Admin\StoryController::class, 'update'])->name('stories.update');
        Route::delete('stories/{story}', [Admin\StoryController::class, 'destroy'])->name('stories.destroy');
    });
});
