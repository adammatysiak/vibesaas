<?php

namespace App\Modules\Helpdesk\Models;

use App\Core\Tenancy\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class TicketSla extends Model
{
    use BelongsToTenant, SoftDeletes;

    protected $table = 'ticket_slas';

    protected $guarded = [];

    /**
     * @return BelongsTo<Ticket, $this>
     */
    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    protected function casts(): array
    {
        return [
            'due_at' => 'datetime',
            'breached_at' => 'datetime',
            'data' => 'array',
        ];
    }
}
