<?php

namespace App\Providers;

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
        // Share unread notifications count with layouts.app
        \Illuminate\Support\Facades\View::composer('layouts.app', function ($view) {
            if (auth()->check()) {
                $view->with('unreadNotifications', 
                    \App\Models\Notification::where('user_id', auth()->id())
                        ->where('read', false)
                        ->count()
                );
            }
        });
    }
}
