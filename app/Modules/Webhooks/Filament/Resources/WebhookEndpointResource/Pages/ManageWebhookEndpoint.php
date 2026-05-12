<?php

namespace App\Modules\Webhooks\Filament\Resources\WebhookEndpointResource\Pages;

use App\Modules\Webhooks\Filament\Resources\WebhookEndpointResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageWebhookEndpoint extends ManageRecords
{
    protected static string $resource = WebhookEndpointResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
