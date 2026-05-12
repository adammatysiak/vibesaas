<?php

namespace App\Modules\Auth\Services;

use App\Core\Tenancy\TenantContext;
use App\Modules\Auth\Models\MagicLoginToken;
use Illuminate\Support\Str;

class MagicLinkService
{
    public function issue(string $email): MagicLoginToken
    {
        $tenantId = app(TenantContext::class)->id();

        return MagicLoginToken::query()->create([
            'tenant_id' => $tenantId,
            'email' => $email,
            'token' => Str::random(64),
            'expires_at' => now()->addMinutes(15),
        ]);
    }

    public function consume(string $token): ?MagicLoginToken
    {
        $tenantId = app(TenantContext::class)->id();

        $query = MagicLoginToken::query()
            ->withoutGlobalScopes()
            ->where('token', $token)
            ->whereNull('used_at')
            ->where('expires_at', '>', now());

        if ($tenantId !== null) {
            $query->where('tenant_id', $tenantId);
        }

        $record = $query->first();

        if (! $record) {
            return null;
        }

        $record->update(['used_at' => now()]);

        return $record->refresh();
    }
}
