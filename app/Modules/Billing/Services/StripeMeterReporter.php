<?php

namespace App\Modules\Billing\Services;

use App\Modules\Billing\Models\UsageEvent;
use Laravel\Cashier\Cashier;

class StripeMeterReporter
{
    public function report(UsageEvent $event): void
    {
        if (! config('cashier.secret')) {
            return;
        }

        $metadata = $event->getAttribute('metadata');
        $payload = ['value' => (string) $event->quantity];

        if (is_array($metadata) && is_string($metadata['stripe_customer_id'] ?? null)) {
            $payload['stripe_customer_id'] = $metadata['stripe_customer_id'];
        }

        Cashier::stripe()->billing->meterEvents->create([
            'event_name' => $event->meter,
            'payload' => $payload,
        ]);

        $event->update(['reported_at' => now()]);
    }
}
