<?php

namespace App\Modules\Billing\Http\Controllers;

use App\Core\Billing\UsageMeter;
use App\Core\Tenancy\TenantContext;
use App\Modules\Directory\Models\Tenant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UsageEventController
{
    public function store(Request $request, UsageMeter $meter): JsonResponse
    {
        $user = $request->user();

        abort_if($user === null, 401);

        $userTenant = $user->tenant;
        if (app(TenantContext::class)->id() === null && $userTenant instanceof Tenant) {
            app(TenantContext::class)->set($userTenant);
        }

        $payload = $request->validate([
            'meter' => ['required', 'string', 'max:150'],
            'quantity' => ['nullable', 'numeric', 'gt:0'],
            'metadata' => ['nullable', 'array'],
        ]);

        $event = $meter->record(
            $payload['meter'],
            $payload['quantity'] ?? 1,
            $payload['metadata'] ?? [],
        );

        abort_if($event === null, 422, 'Tenant context is required.');

        $reportedAt = $event->getAttribute('reported_at');

        return response()->json([
            'id' => $event->getKey(),
            'meter' => $event->meter,
            'quantity' => (float) $event->quantity,
            'tenant_id' => $event->tenant_id,
            'reported_at' => $reportedAt instanceof \DateTimeInterface ? $reportedAt->format(DATE_ATOM) : null,
        ], 201);
    }
}
