<?php

namespace Tests\Feature;

use App\Domains\Orders\Actions\CreateOrderAction;
use App\Http\Controllers\OrderController;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

#[CoversClass(OrderController::class)]
#[CoversClass(CreateOrderAction::class)]
class CreateOrderTest extends TestCase
{
    use DatabaseTransactions;

    #[Test]
    public function shouldValidEntryData(): void
    {
        // Given
        $user = User::factory()->create();

        // When
        $response = $this->postJson('/orders', [
            'name' => 'Test Order',
            'email' => '',
            'phone' => '1234567890',
            'address' => 'Test Address',
        ]);

        // Then
        $response->assertStatus(201);
    }
}
