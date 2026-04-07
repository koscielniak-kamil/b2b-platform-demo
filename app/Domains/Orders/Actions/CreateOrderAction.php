<?php

declare(strict_types=1);

namespace App\Domains\Orders\Actions;

use App\Domains\Orders\Contracts\RepositoryInterface;
use App\Domains\Orders\DTOs\OrderData;
use App\Domains\Orders\Events\OrderCreated;

class CreateOrderAction
{
    public function __construct(
        private readonly RepositoryInterface $repository,
    ) {}

    public function execute(OrderData $orderData): void
    {
        $order = $this->repository->create($orderData);

        OrderCreated::dispatch($order)->afterCommit();
    }
}
