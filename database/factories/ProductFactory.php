<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'sku' => fake()->unique()->regexify('[A-Z]{3}[0-9]{4}'),
            'name' => fake()->words(3, true),
            'price_net' => fake()->numberBetween(100, 10000),
            'vat_rate' => fake()->randomElement([0, 5, 8, 23]),
            'stock' => fake()->numberBetween(0, 1000),
        ];
    }
}
