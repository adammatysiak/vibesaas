<?php

namespace App\Modules\AiHub\Models;

use App\Core\Encryption\EncryptsAttributes;
use Illuminate\Database\Eloquent\Model;

class TenantAiCredential extends Model
{
    use EncryptsAttributes;

    protected $guarded = [];

    protected function casts(): array
    {
        return ['data' => 'array', 'features' => 'array', 'properties' => 'array', 'payload' => 'array', 'metadata' => 'array', 'arguments' => 'array'];
    }
}
