<?php

namespace App\Modules\Catalog\Models;

use App\Core\Tenancy\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CatalogChannel extends Model
{
    use BelongsToTenant, SoftDeletes;

    protected $table = 'catalog_channels';

    protected $guarded = [];

    protected function casts(): array
    {
        return ['data' => 'array'];
    }
}
