<?php

namespace Tests\Feature;

use App\Domains\Orders\Actions\CreateOrderAction;
use App\Http\Controllers\OrderController;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\Concerns\InteractsWithAuthentication;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

#[CoversClass(OrderController::class)]
#[CoversClass(CreateOrderAction::class)]
class CreateOrderTest extends TestCase
{
    use DatabaseTransactions;
    use InteractsWithAuthentication;

    /**
    * @test
    * @covers
    */
    public function shouldReturn401ForUnauthorizedAccess(): void
    {
        // When
        $response = $this->postJson('/api/orders');

        // Then
        $response->assertStatus(401);
    }

//    #[Test]
//    public function shouldValidEntryData(): void
//    {
//        // Given
//
//        // When
//        $response = $this->postJson('/orders', [
//            'notes' => 'Test notes',
//            'items' => [
//                'productId' => '2000',
//                ''
//            ]
//        ]);
//
//        // Then
//        $response->assertStatus(201);
//    }
}
