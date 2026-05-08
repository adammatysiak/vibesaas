<?php

namespace App\Core\Tenancy;

use Illuminate\Support\Facades\DB;

class RlsBootstrapper
{
    public function apply(?string $tenantId): void
    {
        if (! $tenantId || DB::getDriverName() !== 'pgsql') {
            return;
        }
        DB::statement('select set_config(?, ?, true)', ['app.current_tenant', $tenantId]);
    }
}
