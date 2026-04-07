<?php

declare(strict_types=1);

namespace App\Domains\Orders\DTOs;

class OrderData
{
    public readonly string $orderNumber;

    public function __construct(
        public readonly int $userId,
        /** array<int, OrderItem> */
        public readonly array $items,
        public readonly ?string $notes = null,
    ) {
        // todo use some kind of order number generator
        $this->orderNumber = uniqid();
    }
}
