<?php

namespace App\Modules\Helpdesk\Models;

use App\Core\Tenancy\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ticket extends Model
{
    use BelongsToTenant, SoftDeletes;

    protected $table = 'tickets';

    protected $guarded = [];

    /**
     * @return HasMany<TicketSla, $this>
     */
    public function slas(): HasMany
    {
        return $this->hasMany(TicketSla::class);
    }

    protected function casts(): array
    {
        return ['data' => 'array'];
    }
}
