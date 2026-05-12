<?php

namespace App\Core\Ai;

use App\Core\Encryption\EncryptionService;
use App\Core\Tenancy\TenantContext;
use App\Modules\AiHub\Models\TenantAiCredential;
use Laravel\Ai\AiManager;

class TenantProviderResolver
{
    public function credentials(?string $provider = null): ?TenantAiCredential
    {
        $tenantId = app(TenantContext::class)->id();
        if (! $tenantId) {
            return null;
        }

        return TenantAiCredential::query()->where('tenant_id', $tenantId)->when($provider, fn ($q) => $q->where('provider', $provider))->where('enabled', true)->first();
    }

    /**
     * @return array{provider:string,model:string,source:string}
     */
    public function resolve(?string $provider = null, ?string $model = null): array
    {
        return $this->resolveFresh($provider, $model);
    }

    /**
     * @return array{provider:string,model:string,source:string}
     */
    private function resolveFresh(?string $provider = null, ?string $model = null): array
    {
        $credential = $this->credentials($provider);
        if ($credential) {
            $resolvedProvider = (string) $credential->provider;
            $tenantId = app(TenantContext::class)->id();
            $scopedProvider = $tenantId ? "tenant-{$tenantId}-{$resolvedProvider}" : $resolvedProvider;
            $this->applyTenantCredential($resolvedProvider, $scopedProvider, $credential);

            return [
                'provider' => $scopedProvider,
                'model' => $model ?: (string) ($credential->default_model ?: $this->fallbackModelFor($resolvedProvider)),
                'source' => 'tenant',
            ];
        }

        if (app()->environment(['local', 'testing'])) {
            $resolvedProvider = $provider ?: (string) config('vibesaas.local_ai_fallback.provider', config('ai.default', 'ollama'));

            return [
                'provider' => $resolvedProvider,
                'model' => $model ?: $this->fallbackModelFor($resolvedProvider),
                'source' => 'local-fallback',
            ];
        }

        $resolvedProvider = $provider ?: (string) config('vibesaas.platform_ai_fallback.provider', 'openai');

        return [
            'provider' => $resolvedProvider,
            'model' => $model ?: $this->fallbackModelFor($resolvedProvider),
            'source' => 'platform-fallback',
        ];
    }

    private function fallbackModelFor(string $provider): string
    {
        if ($provider === (string) config('vibesaas.local_ai_fallback.provider', 'ollama')) {
            return (string) config('vibesaas.local_ai_fallback.model', 'llama3.1:8b');
        }

        if ($provider === (string) config('vibesaas.platform_ai_fallback.provider', 'openai')) {
            return (string) config('vibesaas.platform_ai_fallback.model', 'gpt-5.5-instant');
        }

        return (string) config('vibesaas.platform_ai_fallback.model', 'gpt-5.5-instant');
    }

    private function applyTenantCredential(string $baseProvider, string $scopedProvider, TenantAiCredential $credential): void
    {
        $encrypted = $credential->getRawOriginal('encrypted_key');
        if (! is_string($encrypted) || $encrypted === '') {
            return;
        }

        try {
            $key = app(EncryptionService::class)->decrypt($encrypted);
        } catch (\Throwable) {
            $key = $encrypted;
        }

        $providerConfig = (array) config("ai.providers.{$baseProvider}", ['driver' => $baseProvider]);
        $providerConfig['driver'] = $providerConfig['driver'] ?? $baseProvider;
        $providerConfig['key'] = $key;

        config()->set("ai.providers.{$scopedProvider}", $providerConfig);
        app(AiManager::class)->forgetInstance($scopedProvider);
    }
}
