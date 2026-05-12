<?php

namespace App\Modules\Webhooks\Filament\Resources\WebhookDeliveryResource\Pages;

use App\Modules\Webhooks\Filament\Resources\WebhookDeliveryResource;
use Filament\Resources\Pages\ManageRecords;

class ManageWebhookDelivery extends ManageRecords
{
    protected static string $resource = WebhookDeliveryResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
