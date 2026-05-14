<?php

namespace App\Modules\Directory\Http\Controllers;

use App\Core\Tenancy\TenantContext;
use App\Modules\Directory\Services\TenantInvitationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TenantInvitationController
{
    public function store(Request $request, TenantInvitationService $invitations): JsonResponse
    {
        $user = $request->user();

        abort_if($user === null, 401);
        abort_unless($user->can('directory.manage') || $user->can('tenants.invite'), 403);

        $payload = $request->validate([
            'email' => ['required', 'email'],
            'role' => ['nullable', 'string', 'max:100'],
            'organization_id' => ['nullable', 'uuid', 'exists:organizations,id'],
        ]);

        $tenant = app(TenantContext::class)->require();

        $invitation = $invitations->invite(
            $tenant,
            $payload['email'],
            $payload['role'] ?? null,
            $payload['organization_id'] ?? null,
        );
        $expiresAt = $invitation->getAttribute('expires_at');

        $response = [
            'id' => $invitation->getKey(),
            'tenant_id' => $invitation->tenant_id,
            'email' => $invitation->email,
            'role' => $invitation->role,
            'expires_at' => $expiresAt instanceof \DateTimeInterface ? $expiresAt->format(DATE_ATOM) : null,
        ];

        if (app()->environment(['local', 'testing'])) {
            $response['token'] = $invitation->token;
        }

        return response()->json($response, 201);
    }

    public function accept(Request $request, string $token, TenantInvitationService $invitations): JsonResponse
    {
        $user = $request->user();

        abort_if($user === null, 401);

        $invitation = $invitations->accept($token, $user);

        abort_if($invitation === null, 422, 'Invitation is invalid, expired, or already used.');

        return response()->json([
            'status' => 'accepted',
            'tenant_id' => $invitation->tenant_id,
            'organization_id' => $invitation->organization_id,
        ]);
    }
}
