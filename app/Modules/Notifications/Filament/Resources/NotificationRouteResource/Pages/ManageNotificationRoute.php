<?php

namespace App\Modules\Notifications\Filament\Resources\NotificationRouteResource\Pages;

use App\Modules\Notifications\Filament\Resources\NotificationRouteResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageNotificationRoute extends ManageRecords
{
    protected static string $resource = NotificationRouteResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
