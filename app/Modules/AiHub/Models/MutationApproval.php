<?php

namespace App\Modules\AiHub\Models;

use App\Core\Tenancy\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;

class MutationApproval extends Model
{
    use BelongsToTenant;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'arguments' => 'array',
            'approved_at' => 'datetime',
        ];
    }
}
