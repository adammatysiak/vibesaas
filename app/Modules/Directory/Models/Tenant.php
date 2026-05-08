<?php

namespace App\Modules\Directory\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    use HasUuids;

    protected $guarded = [];

    protected function casts(): array
    {
        return ['data' => 'array', 'features' => 'array', 'properties' => 'array', 'payload' => 'array', 'metadata' => 'array', 'arguments' => 'array'];
    }
}
