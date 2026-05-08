<?php

namespace App\Modules\Shipping\Models;

use App\Core\Tenancy\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Shipment extends Model
{
    use BelongsToTenant, SoftDeletes;

    protected $table = 'shipments';

    protected $guarded = [];

    protected function casts(): array
    {
        return ['data' => 'array'];
    }
}
