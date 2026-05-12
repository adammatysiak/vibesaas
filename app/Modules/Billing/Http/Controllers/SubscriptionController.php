<?php

namespace App\Modules\Billing\Http\Controllers;

use App\Modules\Billing\Models\BillingPlan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SubscriptionController
{
    public function subscribe(Request $request): JsonResponse
    {
        $user = $request->user();

        abort_if($user === null, 401);

        $payload = $request->validate([
            'plan' => ['required', 'string', 'max:120'],
            'success_url' => ['nullable', 'url'],
            'cancel_url' => ['nullable', 'url'],
        ]);

        $plan = BillingPlan::query()
            ->where('slug', $payload['plan'])
            ->where('active', true)
            ->firstOrFail();

        abort_if(empty($plan->stripe_price_id), 422, 'Selected billing plan has no Stripe price configured.');

        $subscription = $user->subscription('default');

        if ($subscription !== null && ! $subscription->ended()) {
            $subscription->swap($plan->stripe_price_id);

            return response()->json([
                'status' => 'swapped',
                'plan' => $plan->slug,
            ]);
        }

        $checkout = $user->newSubscription('default', $plan->stripe_price_id)
            ->trialDays((int) $plan->trial_days)
            ->checkout([
                'success_url' => $payload['success_url'] ?? route('portal.billing'),
                'cancel_url' => $payload['cancel_url'] ?? route('portal.billing'),
            ]);

        return response()->json([
            'status' => 'checkout',
            'url' => $checkout->getTargetUrl(),
        ]);
    }

    public function cancel(Request $request): JsonResponse
    {
        $user = $request->user();

        abort_if($user === null, 401);

        $subscription = $user->subscription('default');

        abort_if($subscription === null, 404, 'No active subscription.');

        $subscription->cancel();

        return response()->json(['status' => 'cancelled']);
    }

    public function resume(Request $request): JsonResponse
    {
        $user = $request->user();

        abort_if($user === null, 401);

        $subscription = $user->subscription('default');

        abort_if($subscription === null, 404, 'No active subscription.');
        abort_unless($subscription->onGracePeriod(), 422, 'Subscription is not on grace period.');

        $subscription->resume();

        return response()->json(['status' => 'resumed']);
    }
}
