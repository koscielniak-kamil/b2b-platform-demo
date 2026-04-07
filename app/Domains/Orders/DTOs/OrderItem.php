<?php

declare(strict_types=1);

namespace App\Domains\Orders\DTOs;

class OrderItem
{
    public function __construct(
        public readonly int $productId,
        public readonly int $quantity,
    ) {}

    /**
     * @return array<int, OrderItem>
     */
    public static function fromArray(array $data): array
    {
        $array = [];

        foreach ($data as $value) {
            $array[] = new self(
                productId: $value['product_id'],
                quantity: $value['quantity'],
            );
        }

        return $array;
    }
}
