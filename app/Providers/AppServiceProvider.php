<?php

namespace App\Providers;

use App\Models\Booking;
use App\Models\Purchase;
use App\Models\User;
use App\Support\Gamification;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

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
        Paginator::useBootstrapFive();

        // Surface N+1 queries and silently discarded attributes during development.
        Model::shouldBeStrict(! $this->app->isProduction());

        Password::defaults(fn () => $this->app->isProduction()
            ? Password::min(8)->mixedCase()->numbers()->uncompromised()
            : Password::min(8));

        // Company administrators (level 1) manage departments, employees and products.
        Gate::define('admin', fn (User $user) => $user->isAdmin());

        RateLimiter::for('login', function (Request $request) {
            $key = Str::transliterate(Str::lower((string) $request->input('email')).'|'.$request->ip());

            return [
                Limit::perMinute(5)->by($key),
                Limit::perMinute(30)->by($request->ip()),
            ];
        });

        RateLimiter::for('password-reset', fn (Request $request) => [
            Limit::perMinute(3)->by(Str::lower((string) $request->input('email')).'|'.$request->ip()),
            Limit::perHour(20)->by($request->ip()),
        ]);

        RateLimiter::for('register', fn (Request $request) => Limit::perHour(10)->by($request->ip()));

        // Sidebar: profile level and live badge counts.
        View::composer('layouts.sidebar', function ($view) {
            $user = auth()->user();

            $view->with([
                'sidebarTier' => Gamification::tierFor($user),
                'sidebarBadges' => [
                    // Rewards in stock the user can afford right now.
                    'dashboard.redeem' => Purchase::where('purchases.company_id', $user->company_id)
                        ->where('quantity', '>', 0)
                        ->whereHas('product', fn ($q) => $q->where('redeem_points', '<=', $user->points))
                        ->count(),
                    'dashboard.mentor' => Booking::where('user_id', $user->id)
                        ->where('start_date', '>', now())
                        ->count(),
                ],
            ]);
        });

        RateLimiter::for('actions', fn (Request $request) => Limit::perMinute(30)->by($request->user()?->id ?: $request->ip()));
    }
}
