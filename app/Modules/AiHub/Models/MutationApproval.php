<?php

namespace App\Modules\AiHub\Models;

use Illuminate\Database\Eloquent\Model;

class MutationApproval extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['data' => 'array', 'features' => 'array', 'properties' => 'array', 'payload' => 'array', 'metadata' => 'array', 'arguments' => 'array'];
    }
}
