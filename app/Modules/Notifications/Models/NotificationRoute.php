<?php

namespace App\Modules\Notifications\Models;

use App\Core\Tenancy\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class NotificationRoute extends Model
{
    use BelongsToTenant, SoftDeletes;

    protected $table = 'notification_routes';

    protected $guarded = [];

    protected function casts(): array
    {
        return ['data' => 'array'];
    }
}
