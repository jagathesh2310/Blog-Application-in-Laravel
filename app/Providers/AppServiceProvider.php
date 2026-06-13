<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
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
        // Use Bootstrap pagination by default
        Paginator::useBootstrapFive();

        // Register custom collection macros if needed
        $this->registerCollectionMacros();
    }

    /**
     * Register custom collection macros.
     */
    protected function registerCollectionMacros(): void
    {
        if (!Collection::hasMacro('toAssociative')) {
            Collection::macro('toAssociative', function (string $key = 'id', string $value = 'name'): Collection {
                return $this->mapWithKeys(fn ($item) => [$item->{$key} => $item->{$value}]);
            });
        }
    }
}
