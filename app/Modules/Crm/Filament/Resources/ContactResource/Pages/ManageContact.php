<?php

namespace App\Modules\Crm\Filament\Resources\ContactResource\Pages;

use App\Modules\Crm\Filament\Resources\ContactResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageContact extends ManageRecords
{
    protected static string $resource = ContactResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
