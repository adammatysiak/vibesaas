<?php

namespace App\Modules\Compliance\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['data' => 'array', 'features' => 'array', 'properties' => 'array', 'payload' => 'array', 'metadata' => 'array', 'arguments' => 'array'];
    }
}
