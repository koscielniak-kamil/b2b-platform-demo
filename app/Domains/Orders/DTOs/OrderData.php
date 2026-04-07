<?php

declare(strict_types=1);

namespace App\Domains\Orders\DTOs;

class OrderData
{
    public function __construct(
        public readonly string $notes,
        /** array<int, OrderItem> */
        public readonly array $items,
    ) {}
}
