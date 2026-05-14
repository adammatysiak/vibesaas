<?php

namespace App\Modules\Auth\Services;

class SamlHook
{
    public function enabled(): bool
    {
        return (bool) config('services.saml.enabled', false);
    }

    /**
     * @return array{enabled:bool,entity_id:mixed,sso_url:mixed}
     */
    public function metadata(): array
    {
        return [
            'enabled' => $this->enabled(),
            'entity_id' => config('services.saml.entity_id'),
            'sso_url' => config('services.saml.sso_url'),
        ];
    }
}
