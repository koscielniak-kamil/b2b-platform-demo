<?php

declare(strict_types=1);

namespace App\Domains\Orders\VOs;

readonly class OrderNumber
{
    public function __construct(public string $value)
    {
        if (empty($value)) {
            throw new \InvalidArgumentException('Order number cannot be empty');
        }
    }
}
