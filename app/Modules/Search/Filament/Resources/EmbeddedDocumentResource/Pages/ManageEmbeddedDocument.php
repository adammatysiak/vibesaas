<?php

namespace App\Modules\Search\Filament\Resources\EmbeddedDocumentResource\Pages;

use App\Modules\Search\Filament\Resources\EmbeddedDocumentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageEmbeddedDocument extends ManageRecords
{
    protected static string $resource = EmbeddedDocumentResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
