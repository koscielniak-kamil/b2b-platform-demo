<?php

declare(strict_types=1);

namespace Tests\Feature\CreateOrder;

use App\Models\User;
use App\Models\UserContact;

trait TestTrait
{
    public static function invalidEntryData(): \Generator
    {
        yield [
            'data' => [],
            'expected' => 'items',
        ];

        yield [
            'data' => [
                'notes' => 111,
            ],
            'expected' => 'notes',
        ];

        yield [
            'data' => [
                'items' => [],
            ],
            'expected' => 'items',
        ];

        yield [
            'data' => [
                'items' => [
                    ['productId' => '1,2,3',],
                ],
            ],
            'expected' => 'items.0.productId',
        ];

        yield [
            'data' => [
                'items' => [
                    ['quantity' => '1,2,3',],
                ],
            ],
            'expected' => 'items.0.productId',
        ];

        yield [
            'data' => [
                'items' => [
                    ['quantity' => 0,],
                ],
            ],
            'expected' => 'items.0.productId',
        ];

        yield [
            'data' => [
                'items' => [
                    ['quantity' => 10001,],
                ],
            ],
            'expected' => 'items.0.productId',
        ];

        yield [
            'data' => [
                'items' => [
                    [
                        'productId' => 111,
                        'quantity' => 100,
                    ],
                ],
            ],
            'expected' => 'items.0.productId',
        ];
    }

    private function createUserWithContactData(): User
    {
        return User::factory()->has(UserContact::factory()->default()->count(1), 'contacts')->create();
    }

}
