<?php

declare(strict_types=1);

namespace Tests\Feature\CreateOrder;

use App\Domains\Orders\Actions\CreateOrderAction;
use App\Http\Controllers\OrderController;
use App\Http\Requests\CreateOrder;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\Concerns\InteractsWithAuthentication;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

#[CoversClass(OrderController::class)]
#[CoversClass(CreateOrderAction::class)]
#[CoversClass(CreateOrder::class)]
class CreateOrderTest extends TestCase
{
    use DatabaseTransactions;
    use InteractsWithAuthentication;
    use TestTrait;

    #[Test]
    public function shouldReturn401ForUnauthorizedAccess(): void
    {
        // When
        $response = $this->postJson('/api/orders');

        // Then
        $response->assertStatus(401);
    }

    #[Test]
    #[DataProvider('invalidEntryData')]
    public function shouldCheckEndpointValidation(array $data, string $expected): void
    {
        // Given
        $user = User::factory()->create();
        $this->actingAs($user);

        // When
        $response = $this->postJson('/api/orders', $data);

        // Then
        $response->assertStatus(422);
        $response->assertJsonValidationErrors([$expected]);
    }

    #[Test]
    public function shouldReturnExceptionWhenOrderingQuantityIsHigherThanProductStock(): void
    {
        // Given
        $user = User::factory()->create();
        $this->actingAs($user);
        $product = Product::factory()->create(['stock' => 5]);

        $data = [
            'notes' => 'test notes',
            'items' => [
                [
                    'productId' => $product->id,
                    'quantity' => 6,
                ],
            ],
        ];

        // When
        $response = $this->postJson('/api/orders', $data);

        // Then
        $response->assertStatus(400);
    }
}
