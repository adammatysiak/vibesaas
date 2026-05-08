<?php

namespace App\Modules\Auth\Services;

class SamlHook
{
    public function enabled(): bool
    {
        return (bool) config('services.saml.enabled', false);
    }

    public function metadata(): array
    {
        return [
            'enabled' => $this->enabled(),
            'entity_id' => config('services.saml.entity_id'),
            'sso_url' => config('services.saml.sso_url'),
        ];
    }
}
