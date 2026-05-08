<?php

namespace App\Modules\Directory\Services;

use App\Modules\Directory\Models\Tenant;
use App\Modules\Directory\Models\TenantInvitation;
use Illuminate\Support\Str;

class TenantInvitationService
{
    public function invite(Tenant $tenant, string $email, ?string $role = null): TenantInvitation
    {
        return TenantInvitation::query()->create([
            'tenant_id' => $tenant->getKey(),
            'email' => $email,
            'role' => $role,
            'token' => Str::random(48),
            'expires_at' => now()->addDays(7),
        ]);
    }
}
