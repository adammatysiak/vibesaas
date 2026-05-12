<?php

namespace App\Modules\Helpdesk;

use App\Core\Modularity\BaseModuleServiceProvider;
use App\Modules\Helpdesk\Models\Ticket;
use App\Modules\Helpdesk\Models\TicketSla;
use App\Modules\Helpdesk\Policies\HelpdeskModelPolicy;
use Illuminate\Support\Facades\Gate;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    public function id(): string
    {
        return 'helpdesk';
    }

    public function boot(): void
    {
        parent::boot();

        Gate::policy(Ticket::class, HelpdeskModelPolicy::class);
        Gate::policy(TicketSla::class, HelpdeskModelPolicy::class);
    }
}
