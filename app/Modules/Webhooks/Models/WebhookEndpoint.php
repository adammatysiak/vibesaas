<?php

namespace App\Modules\Webhooks\Models;

use App\Core\Tenancy\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class WebhookEndpoint extends Model
{
    use BelongsToTenant, SoftDeletes;

    protected $table = 'webhook_endpoints';

    protected $guarded = [];

    protected function casts(): array
    {
        return ['data' => 'array'];
    }
}
