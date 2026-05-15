<?php

namespace App\Core\Tenancy;

use App\Modules\Directory\Models\Tenant;

class TenantContext
{
    public function __construct(private ?Tenant $tenant = null) {}

    public function set(?Tenant $tenant): void
    {
        $this->tenant = $tenant;
    }

    public function get(): ?Tenant
    {
        return $this->tenant;
    }

    public function id(): ?string
    {
        $key = $this->tenant?->getKey();

        if (is_string($key)) {
            return $key;
        }

        if (is_int($key)) {
            return (string) $key;
        }

        return null;
    }

    public function require(): Tenant
    {
        abort_unless((bool) $this->tenant, 404, 'Tenant could not be resolved.');

        return $this->tenant;
    }
}
