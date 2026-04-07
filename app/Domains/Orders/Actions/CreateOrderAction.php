<?php

namespace App\Domains\Orders\Actions;

use App\Domains\Orders\Contracts\RepositoryInterface;
use App\Domains\Orders\DTOs\OrderData;

class CreateOrderAction
{
    public function __construct(
        private readonly RepositoryInterface $repository,
    ) {}

    public function execute(OrderData $orderData): void
    {
        $order = $this->repository->create($orderData);
        // todo dispatch event
    }
}
