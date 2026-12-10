<?php

namespace App\Providers;

use App\Models\Chapter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Schema::defaultStringLength(191); // safe for older MySQL / MariaDB

        // {chapter} is optional in shared admin screens (home page scope has none), so bind it explicitly.
        Route::model('chapter', Chapter::class);

        View::composer('layouts.public', function ($view) {
            $view->with('navChapters', Chapter::published()->ordered()->get(['id', 'title', 'slug', 'status']));
        });
    }
}
