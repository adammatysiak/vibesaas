<?php

namespace App\Modules\Billing\Filament\Resources\BillingPlanResource\Pages;

use App\Modules\Billing\Filament\Resources\BillingPlanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageBillingPlan extends ManageRecords
{
    protected static string $resource = BillingPlanResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
