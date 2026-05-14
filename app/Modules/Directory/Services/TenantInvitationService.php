<?php

namespace App\Modules\Directory\Services;

use App\Core\Tenancy\TenantContext;
use App\Models\User;
use App\Modules\Directory\Models\Tenant;
use App\Modules\Directory\Models\TenantInvitation;
use Illuminate\Support\Str;

class TenantInvitationService
{
    public function invite(Tenant $tenant, string $email, ?string $role = null, ?string $organizationId = null): TenantInvitation
    {
        return TenantInvitation::query()->updateOrCreate([
            'tenant_id' => $tenant->getKey(),
            'email' => Str::lower($email),
            'accepted_at' => null,
        ], [
            'organization_id' => $organizationId,
            'role' => $role,
            'token' => Str::random(48),
            'expires_at' => now()->addDays(7),
        ]);
    }

    public function accept(string $token, User $user): ?TenantInvitation
    {
        $invitation = TenantInvitation::query()
            ->withoutGlobalScopes()
            ->where('token', $token)
            ->first();

        if (! $invitation || $invitation->accepted_at !== null) {
            return null;
        }

        $expiresAt = $invitation->getAttribute('expires_at');
        if ($expiresAt instanceof \DateTimeInterface && $expiresAt < now()) {
            return null;
        }

        if (! hash_equals(Str::lower($invitation->email), Str::lower($user->email))) {
            return null;
        }

        $invitation->forceFill(['accepted_at' => now()])->save();

        $user->tenants()->syncWithoutDetaching([
            $invitation->tenant_id => ['role' => $invitation->role],
        ]);

        $user->forceFill([
            'tenant_id' => $invitation->tenant_id,
            'organization_id' => $invitation->organization_id,
        ])->save();

        $tenant = Tenant::query()->withoutGlobalScopes()->find($invitation->tenant_id);

        app(TenantContext::class)->set($tenant);
        session(['tenant_id' => $invitation->tenant_id]);

        return $invitation->refresh();
    }
}
