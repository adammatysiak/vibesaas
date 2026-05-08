<?php

namespace App\Modules\Crm\Models;

use App\Core\Tenancy\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Deal extends Model
{
    use BelongsToTenant, SoftDeletes;

    protected $table = 'deals';

    protected $guarded = [];

    protected function casts(): array
    {
        return ['data' => 'array'];
    }
}
