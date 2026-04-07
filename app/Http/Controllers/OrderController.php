<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Domains\Orders\Actions\CreateOrderAction;
use App\Http\Requests\CreateOrder;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    public function store(CreateOrder $request, CreateOrderAction $createOrderAction)
    {
        try {
            $createOrderAction->execute($request->getOrderData());
        } catch (\Throwable $e) {
            Log::error($e->getMessage());
            return response()->json(['message' => 'Something went wrong'], 500);
        }

        return response()->json(['message' => 'Order created successfully'], 201);
    }
}
