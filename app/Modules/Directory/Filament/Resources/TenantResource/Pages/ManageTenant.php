<?php

namespace App\Modules\Directory\Filament\Resources\TenantResource\Pages;

use App\Modules\Directory\Filament\Resources\TenantResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageTenant extends ManageRecords
{
    protected static string $resource = TenantResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
