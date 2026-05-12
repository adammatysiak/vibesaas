<?php

namespace App\Modules\Webhooks\Models;

use App\Core\Tenancy\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;

class WebhookInboundEvent extends Model
{
    use BelongsToTenant;

    protected $table = 'webhook_inbound_events';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'data' => 'array',
            'received_at' => 'datetime',
            'processed_at' => 'datetime',
        ];
    }
}
