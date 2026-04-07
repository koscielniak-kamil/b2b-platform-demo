<?php

declare(strict_types=1);

namespace App\Domains\Users\Models;

use App\Models\UserContact as Model;

class UserContact extends Model
{
    protected $guarded = [];

    public function getAddress(): string
    {
        return "[{$this->country_code}] {$this->street}, {$this->postal_code} {$this->city}";
    }
}
