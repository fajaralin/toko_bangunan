<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Category;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Check if categories table exists before sharing to avoid migration errors
        if (Schema::hasTable('categories')) {
            View::share('globalCategories', Category::all());
        } else {
            View::share('globalCategories', collect());
        }
    }
}
