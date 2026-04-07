<?php

declare(strict_types=1);

namespace App\Domains\Orders\Enums;

enum OrderStatus: string
{
    case PENDING = 'pending';
    case PAID = 'paid';
    case SHIPPED = 'shipped';
    case CANCELLED = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Oczekujące',
            self::PAID => 'Opłacone',
            self::SHIPPED => 'Wysłane',
            self::CANCELLED => 'Anulowane',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::PENDING => 'gray',
            self::PAID => 'green',
            self::SHIPPED => 'blue',
            self::CANCELLED => 'red',
        };
    }

    public function canBeCancelled(): bool
    {
        return in_array($this, [self::PENDING, self::PAID]);
    }
}
