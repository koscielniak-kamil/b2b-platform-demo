<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Domains\Orders\DTOs\OrderData;
use App\Domains\Orders\DTOs\OrderItemData;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CreateOrder extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'notes' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.productId' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:10000'],
        ];
    }

    public function getOrderData(): OrderData
    {
        return new OrderData(
            userId: $this->user()->id,
            notes: $this->input('notes'),
            items: OrderItemData::fromArray($this->array('items')),
        );
    }
}
