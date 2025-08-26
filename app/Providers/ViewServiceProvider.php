<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Post;
use App\Models\Category;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        View::composer(['blog.index', 'blog.show'], function ($view) {
            $view->with('recentPosts', Post::latest()->take(5)->get());
            $view->with('categories', Category::all());
        });
    }
}
