<?php

namespace App\Modules\Billing\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BillingPortalController
{
    public function __invoke(Request $request): JsonResponse
    {
        $user = $request->user();

        abort_if($user === null, 401);
        abort_if(! method_exists($user, 'hasStripeId') || ! $user->hasStripeId(), 422, 'Stripe customer is missing.');

        $payload = $request->validate([
            'return_url' => ['nullable', 'url'],
        ]);

        $url = $user->billingPortalUrl($payload['return_url'] ?? route('portal.billing'));

        return response()->json(['url' => $url]);
    }
}
