<?php

declare(strict_types=1);

namespace App\Domains\Orders\Listeners;

use App\Domains\Orders\Events\OrderCreated;
use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;

class SendOrderConfirmation implements ShouldQueueAfterCommit
{
    public function handle(OrderCreated $event): void
    {
        // todo send email notification
    }
}
