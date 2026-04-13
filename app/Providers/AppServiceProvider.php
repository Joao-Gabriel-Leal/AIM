<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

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
        Gate::before(function (User $user) {
            return $user->is_super_admin ? true : null;
        });

        View::composer('*', function ($view): void {
            $user = auth()->user();

            if (! $user) {
                return;
            }

            $sidebarSectors = $user->is_super_admin
                ? \App\Models\Sector::query()->orderBy('name')->get()
                : $user->sectors()->withPivot('role')->orderBy('name')->get();

            $view->with('sidebarSectors', $sidebarSectors);
            $view->with('latestNotifications', $user->notifications()->latest()->limit(6)->get());
            $view->with('unreadNotificationsCount', $user->unreadNotifications()->count());
        });
    }
}
