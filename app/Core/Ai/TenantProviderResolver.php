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
            $credentialProvider = $credential->provider;
            $resolvedProvider = $credentialProvider !== ''
                ? $credentialProvider
                : $this->fallbackProvider($provider);
            $tenantId = app(TenantContext::class)->id();
            $scopedProvider = $tenantId ? "tenant-{$tenantId}-{$resolvedProvider}" : $resolvedProvider;
            $this->applyTenantCredential($resolvedProvider, $scopedProvider, $credential);
            $defaultModel = $credential->default_model;

            return [
                'provider' => $scopedProvider,
                'model' => $model ?: (is_string($defaultModel) && $defaultModel !== '' ? $defaultModel : $this->fallbackModelFor($resolvedProvider)),
                'source' => 'tenant',
            ];
        }

        if (app()->environment(['local', 'testing'])) {
            $resolvedProvider = $this->fallbackProvider($provider, true);

            return [
                'provider' => $resolvedProvider,
                'model' => $model ?: $this->fallbackModelFor($resolvedProvider),
                'source' => 'local-fallback',
            ];
        }

        $resolvedProvider = $this->fallbackProvider($provider);

        return [
            'provider' => $resolvedProvider,
            'model' => $model ?: $this->fallbackModelFor($resolvedProvider),
            'source' => 'platform-fallback',
        ];
    }

    private function fallbackModelFor(string $provider): string
    {
        if ($provider === $this->fallbackProvider(null, true)) {
            return $this->configString('vibesaas.local_ai_fallback.model', 'llama3.1:8b');
        }

        if ($provider === $this->fallbackProvider(null)) {
            return $this->configString('vibesaas.platform_ai_fallback.model', 'gpt-5.5-instant');
        }

        return $this->configString('vibesaas.platform_ai_fallback.model', 'gpt-5.5-instant');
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

    private function fallbackProvider(?string $explicit = null, bool $local = false): string
    {
        if (is_string($explicit) && $explicit !== '') {
            return $explicit;
        }

        return $local
            ? $this->configString('vibesaas.local_ai_fallback.provider', $this->configString('ai.default', 'ollama'))
            : $this->configString('vibesaas.platform_ai_fallback.provider', 'openai');
    }

    private function configString(string $key, string $fallback): string
    {
        $value = config($key, $fallback);

        return is_string($value) && $value !== '' ? $value : $fallback;
    }
}
