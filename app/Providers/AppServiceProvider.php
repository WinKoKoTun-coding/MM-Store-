<?php

namespace App\Providers;

use App\Contracts\ProductRepository;
use App\Models\User;
use App\Repositories\EloquentProductRepository;
use App\Services\CartService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(ProductRepository::class, EloquentProductRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('manage-products', fn (User $user): bool => $user->isAdmin());

        RateLimiter::for('orders', function (Request $request): Limit {
            $key = $request->user()
                ? 'user:'.$request->user()->getAuthIdentifier()
                : 'ip:'.$request->ip();

            return Limit::perMinute(10)->by($key);
        });

        View::composer('layouts.app', function ($view): void {
            $view->with('cartItemCount', app(CartService::class)->itemCount(request()));
        });
    }
}
