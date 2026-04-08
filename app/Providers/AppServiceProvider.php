<?php

declare(strict_types=1);

namespace App\Providers;

use App\Domains\Orders\Contracts\RepositoryInterface;
use App\Domains\Orders\Repositories\OrderRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public $bindings = [
        RepositoryInterface::class => OrderRepository::class,
    ];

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
        //
    }
}
