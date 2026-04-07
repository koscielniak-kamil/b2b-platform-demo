<?php

declare(strict_types=1);

namespace App\Domains\Products\Models;

use App\Models\Product as Model;

class Product extends Model
{
    public function hasStock(int $quantity): void
    {
        if ($this->quantity < $quantity) {
            throw new \DomainException('Product does not have enough stock');
        }
    }
}
