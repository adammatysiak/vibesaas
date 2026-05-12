<?php

namespace App\Modules\Crm\Models;

use App\Core\Tenancy\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pipeline extends Model
{
    use BelongsToTenant, SoftDeletes;

    protected $table = 'crm_pipelines';

    protected $guarded = [];

    protected function casts(): array
    {
        return ['data' => 'array'];
    }
}
