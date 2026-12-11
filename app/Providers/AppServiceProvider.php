<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\SiteSetting;
use App\Services\CartService;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(CartService::class, fn () => new CartService());
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            $settings = [];
            $navCategories = collect();
            $cartCount = 0;

            try {
                if (Schema::hasTable('site_settings')) {
                    $settings = SiteSetting::query()->pluck('value', 'key')->toArray();
                }
                if (Schema::hasTable('categories')) {
                    $navCategories = Category::active()->orderBy('sort_order')->take(6)->get();
                }
            } catch (\Throwable $e) {
                // Keep defaults when DB is unavailable (e.g. during setup).
            }

            try {
                $cartCount = app(CartService::class)->count();
            } catch (\Throwable $e) {
                $cartCount = 0;
            }

            $view->with('siteSettings', $settings);
            $view->with('navCategories', $navCategories);
            $view->with('cartCount', $cartCount);
        });
    }
}
