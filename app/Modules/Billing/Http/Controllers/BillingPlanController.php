<?php

namespace App\Modules\Billing\Http\Controllers;

use App\Modules\Billing\Models\BillingPlan;
use Illuminate\Http\JsonResponse;

class BillingPlanController
{
    public function index(): JsonResponse
    {
        $plans = BillingPlan::query()
            ->where('active', true)
            ->orderBy('id')
            ->get(['id', 'name', 'slug', 'trial_days', 'features']);

        return response()->json(['data' => $plans]);
    }
}
