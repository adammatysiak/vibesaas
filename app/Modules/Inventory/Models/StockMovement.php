<?php

namespace App\Modules\Inventory\Models;

use App\Core\Tenancy\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StockMovement extends Model
{
    use BelongsToTenant, SoftDeletes;

    protected $table = 'stock_movements';

    protected $guarded = [];

    protected function casts(): array
    {
        return ['data' => 'array'];
    }
}
