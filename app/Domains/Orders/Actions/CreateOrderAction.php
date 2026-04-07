<?php

declare(strict_types=1);

namespace App\Domains\Orders\Actions;

use App\Domains\Orders\Contracts\RepositoryInterface;
use App\Domains\Orders\DTOs\OrderData;
use App\Domains\Orders\DTOs\OrderItem;
use App\Domains\Orders\Events\OrderCreated;
use App\Domains\Products\Models\Product;

class CreateOrderAction
{
    public function __construct(
        private readonly RepositoryInterface $repository,
    ) {}

    /**
     * @throws \Throwable
     */
    public function execute(OrderData $orderData): void
    {
        \DB::transaction(function () use ($orderData) {
            $order = $this->repository->create($orderData);

            /** @var OrderItem $item */
            foreach ($orderData->items as $item) {
                $product = Product::query()->lockForUpdate()->findOrFail($item->productId);
                $product->hasStock($item->quantity);
            }

            OrderCreated::dispatch($order)->afterCommit();
        });
    }
}
