<?php

namespace App\Providers;

use App\Models\Post;
use App\Models\Setting;
use App\Models\Category;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);
        Paginator::useBootstrap();
        $setting = Setting::checkSettings();
        $categories = Category::with('children')->where('parent', 0)->orWhere('parent', null)->get();
        $lastFivePosts = Post::with('category', 'user')->orderBy('id')->limit(5)->get();
        View()->share([
            'setting' => $setting,
            'categories' => $categories,
            'lastFivePosts' => $lastFivePosts,
        ]);
    }
}
