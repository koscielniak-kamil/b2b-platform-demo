<?php

declare(strict_types=1);

namespace App\Domains\Users\Models;

use App\Models\User as Model;

class User extends Model
{
    public function getDefaultContact(): UserContact
    {
        return new UserContact($this->contacts()->where('default', true)->firstOrFail()->toArray());
    }

}
