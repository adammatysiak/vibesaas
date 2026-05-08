<?php

namespace App\Modules\Automations\Models;

use App\Core\Tenancy\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;

class AutomationWorkflow extends Model
{
    use BelongsToTenant;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'definition' => 'array',
            'enabled' => 'boolean',
            'last_ran_at' => 'datetime',
        ];
    }
}
