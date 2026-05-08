<?php

namespace App\Modules\Oms\Models;

use App\Core\Tenancy\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use BelongsToTenant, SoftDeletes;

    protected $table = 'orders';

    protected $guarded = [];

    protected function casts(): array
    {
        return ['data' => 'array'];
    }
}
