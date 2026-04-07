<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\UserContact;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UserContact>
 */
class UserContactFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => UserFactory::new(),
            'type' => fake()->randomElement(['shipping', 'billing']),
            'company_name' => fake()->company(),
            'vat_id' => fake()->numerify('PL##########N'),
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'phone' => fake()->phoneNumber(),
            'street' => fake()->streetAddress(),
            'city' => fake()->city(),
            'postal_code' => fake()->postcode(),
            'country_code' => fake()->countryCode(),
            'default' => fake()->boolean(),
        ];
    }

    public function default(): self
    {
        return $this->state(fn(array $attributes) => [
            'default' => true,
        ]);
    }
}
