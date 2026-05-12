<?php

namespace App\Modules\Webhooks;

use App\Core\Modularity\BaseModuleServiceProvider;
use App\Modules\Webhooks\Models\OutboxEvent;
use App\Modules\Webhooks\Models\WebhookDelivery;
use App\Modules\Webhooks\Models\WebhookEndpoint;
use App\Modules\Webhooks\Models\WebhookInboundEvent;
use App\Modules\Webhooks\Policies\WebhooksModelPolicy;
use Illuminate\Support\Facades\Gate;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    public function id(): string
    {
        return 'webhooks';
    }

    public function boot(): void
    {
        parent::boot();

        Gate::policy(WebhookEndpoint::class, WebhooksModelPolicy::class);
        Gate::policy(WebhookDelivery::class, WebhooksModelPolicy::class);
        Gate::policy(WebhookInboundEvent::class, WebhooksModelPolicy::class);
        Gate::policy(OutboxEvent::class, WebhooksModelPolicy::class);
    }
}
