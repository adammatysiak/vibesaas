<?php

namespace App\Modules\Directory\Models;

use Illuminate\Database\Eloquent\Model;

class TenantInvitation extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'accepted_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }
}
