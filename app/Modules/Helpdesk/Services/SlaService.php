<?php

namespace App\Modules\Helpdesk\Services;

use App\Modules\Helpdesk\Models\Ticket;
use App\Modules\Helpdesk\Models\TicketSla;
use Carbon\CarbonInterface;

class SlaService
{
    /**
     * @param  array<string,mixed>  $data
     */
    public function assign(Ticket $ticket, CarbonInterface $dueAt, array $data = []): TicketSla
    {
        return TicketSla::query()->create([
            'ticket_id' => $ticket->getKey(),
            'name' => $data['name'] ?? 'default',
            'status' => 'open',
            'due_at' => $dueAt,
            'data' => $data,
        ]);
    }

    public function refreshStatus(TicketSla $sla, ?CarbonInterface $now = null): TicketSla
    {
        $now ??= now();
        $isBreached = $sla->status !== 'resolved' && $now->greaterThan($sla->due_at);

        if (! $isBreached) {
            return $sla;
        }

        $sla->update([
            'status' => 'breached',
            'breached_at' => $sla->breached_at ?? $now,
        ]);

        return $sla->refresh();
    }
}
