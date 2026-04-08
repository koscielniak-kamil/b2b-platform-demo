<?php

declare(strict_types=1);

namespace App\Providers;

use App\Domains\Orders\Events\OrderCreated;
use App\Domains\Orders\Listeners\SendOrderConfirmation;
use Illuminate\Support\ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected array $listen = [
        OrderCreated::class => [
            SendOrderConfirmation::class,
        ],
    ];

    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
