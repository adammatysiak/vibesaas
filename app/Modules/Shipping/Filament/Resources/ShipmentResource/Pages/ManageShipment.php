<?php

namespace App\Modules\Shipping\Filament\Resources\ShipmentResource\Pages;

use App\Modules\Shipping\Filament\Resources\ShipmentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageShipment extends ManageRecords
{
    protected static string $resource = ShipmentResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
