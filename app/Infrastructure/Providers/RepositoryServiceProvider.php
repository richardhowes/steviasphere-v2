<?php

declare(strict_types=1);

namespace App\Infrastructure\Providers;

use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Bind repository interfaces to implementations
        $this->app->bind(
            \App\Infrastructure\Repositories\Contracts\FarmRepositoryInterface::class,
            \App\Infrastructure\Repositories\Eloquent\FarmRepository::class
        );

        // Add more repository bindings as needed
        // $this->app->bind(
        //     \App\Infrastructure\Repositories\Contracts\FieldRepositoryInterface::class,
        //     \App\Infrastructure\Repositories\Eloquent\FieldRepository::class
        // );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}