<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Tag;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to your application's "home" route.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    public const HOME = '/home';

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     */
    public function boot(): void
    {
        $this->configureRateLimiting();
        $this->configureRouteModelBindings();

        $this->routes(function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }

    /**
     * Configure the rate limiters for the application.
     */
    protected function configureRateLimiting(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });
    }

    /**
     * Configure the route model bindings for the application.
     */
    protected function configureRouteModelBindings(): void
    {
        Route::model('article', Article::class);
        Route::model('category', Category::class);
        Route::model('tag', Tag::class);
        Route::model('comment', Comment::class);

        // Implicit route model binding with soft-deleted models
        Route::bind('article', function (string $value) {
            return Article::where('id', $value)->firstOrFail();
        });

        Route::bind('category', function (string $value) {
            return Category::where('id', $value)->firstOrFail();
        });

        Route::bind('tag', function (string $value) {
            return Tag::where('id', $value)->firstOrFail();
        });

        Route::bind('comment', function (string $value) {
            return Comment::where('id', $value)->firstOrFail();
        });
    }
}
