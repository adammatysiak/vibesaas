<?php

namespace App\Modules\Webhooks\Filament\Resources\WebhookInboundEventResource\Pages;

use App\Modules\Webhooks\Filament\Resources\WebhookInboundEventResource;
use Filament\Resources\Pages\ManageRecords;

class ManageWebhookInboundEvent extends ManageRecords
{
    protected static string $resource = WebhookInboundEventResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
