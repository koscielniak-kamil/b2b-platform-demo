<?php

declare(strict_types=1);

namespace App\Domains\Orders\DTOs;

class OrderItemData
{
    public function __construct(
        public readonly int $productId,
        public readonly int $quantity,
    ) {}

    /**
     * @return array<int, OrderItemData>
     */
    public static function fromArray(array $data): array
    {
        $array = [];

        foreach ($data as $value) {
            $array[] = new self(
                productId: $value['productId'],
                quantity: $value['quantity'],
            );
        }

        return $array;
    }
}
