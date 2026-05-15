<?php

namespace App\Modules\AiHub\Http\Controllers;

use App\Core\Tenancy\TenantContext;
use App\Modules\AiHub\Models\TenantAiCredential;
use App\Modules\Directory\Models\Tenant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CredentialController
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        abort_if($user === null, 401);
        abort_unless($user->can('aihub.view') || $user->can('aihub.manage'), 403);

        $credentials = TenantAiCredential::query()
            ->orderBy('provider')
            ->get();

        return response()->json([
            'data' => $credentials->map(fn (TenantAiCredential $credential): array => $this->transform($credential)),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();

        abort_if($user === null, 401);
        abort_unless($user->can('aihub.manage'), 403);

        $payload = $request->validate([
            'provider' => ['required', 'string', 'max:120'],
            'api_key' => ['required', 'string', 'max:4000'],
            'default_model' => ['nullable', 'string', 'max:120'],
            'enabled' => ['nullable', 'boolean'],
        ]);

        $tenantId = $this->resolveTenantId($request);

        $credential = TenantAiCredential::query()->updateOrCreate(
            ['tenant_id' => $tenantId, 'provider' => strtolower($payload['provider'])],
            [
                'encrypted_key' => $payload['api_key'],
                'default_model' => $payload['default_model'] ?? null,
                'enabled' => (bool) ($payload['enabled'] ?? true),
            ]
        );

        return response()->json(['data' => $this->transform($credential)], 201);
    }

    public function update(Request $request, TenantAiCredential $credential): JsonResponse
    {
        $user = $request->user();

        abort_if($user === null, 401);
        abort_unless($user->can('aihub.manage'), 403);

        $payload = $request->validate([
            'api_key' => ['nullable', 'string', 'max:4000'],
            'default_model' => ['nullable', 'string', 'max:120'],
            'enabled' => ['nullable', 'boolean'],
        ]);

        if (array_key_exists('api_key', $payload) && $payload['api_key'] !== null && $payload['api_key'] !== '') {
            $credential->encrypted_key = $payload['api_key'];
        }

        if (array_key_exists('default_model', $payload)) {
            $credential->default_model = $payload['default_model'];
        }

        if (array_key_exists('enabled', $payload)) {
            $credential->enabled = (bool) $payload['enabled'];
        }

        $credential->save();

        return response()->json(['data' => $this->transform($credential)]);
    }

    public function destroy(Request $request, TenantAiCredential $credential): JsonResponse
    {
        $user = $request->user();

        abort_if($user === null, 401);
        abort_unless($user->can('aihub.manage'), 403);

        $credential->delete();

        return response()->json([], 204);
    }

    /**
     * @return array<string,mixed>
     */
    private function transform(TenantAiCredential $credential): array
    {
        $encryptedKey = $credential->getRawOriginal('encrypted_key');

        return [
            'id' => $credential->getKey(),
            'tenant_id' => $credential->tenant_id,
            'provider' => $credential->provider,
            'default_model' => $credential->default_model,
            'enabled' => (bool) $credential->enabled,
            'has_key' => is_string($encryptedKey) && $encryptedKey !== '',
            'updated_at' => $credential->updated_at?->toISOString(),
        ];
    }

    private function resolveTenantId(Request $request): string
    {
        $tenants = app(TenantContext::class);
        $tenant = $tenants->get();

        $userTenant = $request->user()?->tenant;
        if ($tenant === null && $userTenant instanceof Tenant) {
            $tenant = $userTenant;
            $tenants->set($tenant);
        }

        abort_if($tenant === null, 422, 'Tenant context is required.');

        $tenantId = $tenant->getKey();
        abort_unless(is_string($tenantId) || is_int($tenantId), 422, 'Tenant id must be scalar.');

        return (string) $tenantId;
    }
}
