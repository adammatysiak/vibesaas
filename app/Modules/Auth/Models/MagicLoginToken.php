<?php

namespace App\Modules\Auth\Models;

use Illuminate\Database\Eloquent\Model;

class MagicLoginToken extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'used_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }
}
