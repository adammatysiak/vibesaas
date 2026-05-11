<?php

namespace App\Modules\Automations\Filament\Resources\AutomationWorkflowResource\Pages;

use App\Modules\Automations\Filament\Resources\AutomationWorkflowResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageAutomationWorkflow extends ManageRecords
{
    protected static string $resource = AutomationWorkflowResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
