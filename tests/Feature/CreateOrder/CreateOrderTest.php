<?php

declare(strict_types=1);

namespace Tests\Feature\CreateOrder;

use App\Domains\Orders\Actions\CreateOrderAction;
use App\Domains\Orders\Enums\OrderStatus;
use App\Domains\Orders\Events\OrderCreated;
use App\Domains\Users\Models\UserContact;
use App\Http\Controllers\OrderController;
use App\Http\Requests\CreateOrder;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\Concerns\InteractsWithAuthentication;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Event;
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
        $user = $this->createUserWithContactData();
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

    #[Test]
    public function shouldCreateNewOrderInDatabaseAndDispatchEvent(): void
    {
        // Given
        Event::fake();
        $user = $this->createUserWithContactData();
        $this->actingAs($user);
        $products = Product::factory()->count(2)->create([
            'stock' => 10000,
            'price_net' => 200, // 2 PLN in grosz
            'vat_rate' => 23,
        ]);

        $data = [
            'notes' => null,
            'items' => [
                [
                    'productId' => $products->first()->id,
                    'quantity' => 1500,
                ],
                [
                    'productId' => $products->last()->id,
                    'quantity' => 800,
                ],
            ],
        ];

        // When
        $response = $this->postJson('/api/orders', $data);

        // Then
        $response->assertStatus(201);
        $contact = UserContact::query()->where('user_id', $user->id)->first();
        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'notes' => null,
            'status' => OrderStatus::PENDING->value,
            'total_net' => 460000,
            'total_gross' => 565800,
            'customer_name' => $user->name,
            'customer_email' => $user->email,
            'customer_phone' => $contact->phone,
            'customer_address' => $contact->getAddress(),
        ]);
        $this->assertDatabaseHas('order_items', [
            'product_id' => $products->first()->id,
            'quantity' => 1500,
        ]);
        $this->assertDatabaseHas('order_items', [
            'product_id' => $products->last()->id,
            'quantity' => 800,
        ]);

        Event::assertDispatched(OrderCreated::class);
    }
}
