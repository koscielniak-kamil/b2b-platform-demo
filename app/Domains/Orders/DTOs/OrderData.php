<?php

declare(strict_types=1);

namespace App\Domains\Orders\DTOs;

class OrderData {

    public function __construct(
        public readonly string $customerName,
        public readonly string $customerEmail,
        public readonly string $customerPhone,
        public readonly string $customerAddress,
        public readonly array $items,
    ){}
}
