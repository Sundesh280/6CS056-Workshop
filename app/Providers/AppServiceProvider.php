<?php

namespace App\Providers;

use App\Models\Course;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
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
        Gate::define('access-admin', function (User $user): bool {
            return $user->role === 'admin';
        });

        Gate::define('manage-course', function (User $user, Course $course): bool {
            return $user->role === 'admin' || $user->id === $course->user_id;
        });

        View::composer(['course.*', 'student.*'], function ($view): void {
            $view->with('routePrefix', request()->routeIs('admin.*') ? 'admin.' : '');
        });
    }
}
