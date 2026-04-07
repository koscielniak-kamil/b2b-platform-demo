<?php

declare(strict_types=1);

namespace App\Domains\Orders\Actions;

use App\Domains\Orders\Contracts\RepositoryInterface;
use App\Domains\Orders\DTOs\CustomerData;
use App\Domains\Orders\DTOs\OrderData;
use App\Domains\Orders\DTOs\OrderItemData;
use App\Domains\Orders\Events\OrderCreated;
use App\Domains\Products\Models\Product;
use App\Domains\Users\Models\User;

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
            $customerData = $this->getCustomerData($orderData);

            $order = $this->repository->create($orderData, $customerData);

            /** @var OrderItemData $item */
            foreach ($orderData->items as $item) {
                $product = Product::query()->lockForUpdate()->findOrFail($item->productId);
                $product->hasStock($item->quantity);
                $order->addItem($product, $item->quantity);
            }

            $order->calculateTotals();
            $order->save();

            OrderCreated::dispatch($order);
        });
    }

    private function getCustomerData(OrderData $orderData): CustomerData
    {
        $customer = User::query()->with('contacts')->findOrFail($orderData->userId);
        $customerContact = $customer->getDefaultContact();
        return new CustomerData(
            vatId: $customerContact->vat_id,
            name: $customer->name,
            email: $customer->email,
            phone: $customerContact->phone,
            address: $customerContact->getAddress()
        );
    }
}
