<?php

namespace App\Modules\Inventory\Filament\Resources\WarehouseResource\Pages;

use App\Modules\Inventory\Filament\Resources\WarehouseResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageWarehouse extends ManageRecords
{
    protected static string $resource = WarehouseResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
