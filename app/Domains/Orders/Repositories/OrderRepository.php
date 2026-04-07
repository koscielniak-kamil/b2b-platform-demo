<?php

declare(strict_types=1);

namespace App\Domains\Orders\Repositories;

use App\Domains\Orders\Contracts\RepositoryInterface;
use App\Domains\Orders\DTOs\OrderData;
use App\Domains\Orders\Models\Order;

class OrderRepository implements RepositoryInterface
{
    public function create(OrderData $data): Order
    {
        return Order::create([
            //            'customer_id' => $data->customer_id,
            //            'total_amount' => $data->total_amount,
            //            'status' => $data->status,
        ]);
    }
}
