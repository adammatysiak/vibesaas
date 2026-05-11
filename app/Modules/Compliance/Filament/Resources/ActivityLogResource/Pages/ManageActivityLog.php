<?php

namespace App\Modules\Compliance\Filament\Resources\ActivityLogResource\Pages;

use App\Modules\Compliance\Filament\Resources\ActivityLogResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageActivityLog extends ManageRecords
{
    protected static string $resource = ActivityLogResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
