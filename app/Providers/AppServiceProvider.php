<?php

namespace App\Providers;

use App\Models\Item;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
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
        View::composer('layouts.app', function ($view) {
            if (! Auth::check()) {
                return;
            }

            $baseQuery = Item::where('is_active', true)->belowMinimum();

            $view->with('navLow', (clone $baseQuery)->orderBy('current_stock')->limit(5)->get())
                ->with('navLowCount', (clone $baseQuery)->count());
        });
    }
}