<?php

namespace App\Modules\AiHub\Filament\Resources\MutationApprovalResource\Pages;

use App\Modules\AiHub\Filament\Resources\MutationApprovalResource;
use Filament\Resources\Pages\ManageRecords;

class ManageMutationApproval extends ManageRecords
{
    protected static string $resource = MutationApprovalResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
