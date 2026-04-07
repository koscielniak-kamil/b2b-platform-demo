<?php

declare(strict_types=1);

namespace App\Domains\Orders\Models;

use App\Domains\Products\Models\Product;
use App\Models\Order as Model;
use App\Models\OrderItem;

class Order extends Model
{
    protected $guarded = [];

    public function addItem(Product $product, int $quantity): void
    {
        $this->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'quantity' => $quantity,
            'price_net' => $product->price_net,
            'vat_rate' => $product->vat_rate,
        ]);
    }

    public function calculateTotals(): void
    {
        $this->total_net = $this->items->sum(function (OrderItem $item) {
            return $item->quantity * $item->price_net;
        });
        $this->total_gross = $this->items->sum(function (OrderItem $item) {
            return $item->quantity * ($item->price_net + $item->price_net * $item->vat_rate / 100);
        });
    }
}
