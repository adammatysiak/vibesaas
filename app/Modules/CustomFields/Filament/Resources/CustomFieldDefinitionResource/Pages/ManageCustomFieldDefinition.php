<?php

namespace App\Modules\CustomFields\Filament\Resources\CustomFieldDefinitionResource\Pages;

use App\Modules\CustomFields\Filament\Resources\CustomFieldDefinitionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageCustomFieldDefinition extends ManageRecords
{
    protected static string $resource = CustomFieldDefinitionResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
