<?php

declare(strict_types=1);

namespace App\Domains\Orders\Repositories;

use App\Domains\Orders\Contracts\RepositoryInterface;
use App\Domains\Orders\DTOs\CustomerData;
use App\Domains\Orders\DTOs\OrderData;
use App\Domains\Orders\Enums\OrderStatus;
use App\Domains\Orders\Models\Order;

class OrderRepository implements RepositoryInterface
{
    public function create(OrderData $data, CustomerData $customerData): Order
    {
        return Order::create([
            'user_id' => $data->userId,
            'order_number' => $data->orderNumber,
            'status' => OrderStatus::PENDING->value,
            'total_net' => 0,
            'total_gross' => 0,
            'notes' => $data->notes,
            'customer_name' => $customerData->name,
            'customer_email' => $customerData->email,
            'customer_phone' => $customerData->phone,
            'customer_address' => $customerData->address,
        ]);
    }
}
