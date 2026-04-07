<?php

declare(strict_types=1);

namespace App\Domains\Orders\DTOs;

class CustomerData
{
    public function __construct(
        public readonly string $vatId,
        public readonly string $name,
        public readonly string $email,
        public readonly ?string $phone = null,
        public readonly string $address,
    ) {}
}
