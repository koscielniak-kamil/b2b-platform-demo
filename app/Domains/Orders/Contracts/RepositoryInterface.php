<?php

declare(strict_types=1);

namespace App\Domains\Orders\Contracts;

use App\Domains\Orders\DTOs\CustomerData;
use App\Domains\Orders\DTOs\OrderData;
use App\Domains\Orders\Models\Order;

interface RepositoryInterface
{
    public function create(OrderData $data, CustomerData $customerData): Order;
}
