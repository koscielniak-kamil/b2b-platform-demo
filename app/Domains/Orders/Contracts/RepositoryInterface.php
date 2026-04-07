<?php

namespace App\Domains\Orders\Contracts;

use App\Domains\Orders\DTOs\OrderData;
use App\Domains\Orders\Models\Order;

interface RepositoryInterface
{
    public function create(OrderData $data): Order;
}
