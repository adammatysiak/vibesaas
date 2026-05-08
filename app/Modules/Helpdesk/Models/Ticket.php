<?php

namespace App\Modules\Helpdesk\Models;

use App\Core\Tenancy\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ticket extends Model
{
    use BelongsToTenant, SoftDeletes;

    protected $table = 'tickets';

    protected $guarded = [];

    protected function casts(): array
    {
        return ['data' => 'array'];
    }
}
