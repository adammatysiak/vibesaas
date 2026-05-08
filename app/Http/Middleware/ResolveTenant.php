<?php

namespace App\Http\Middleware;

use App\Core\Tenancy\RlsBootstrapper;
use App\Core\Tenancy\TenantContext;
use App\Modules\Directory\Models\Tenant;
use Closure;
use Illuminate\Http\Request;

class ResolveTenant
{
    public function __construct(private readonly TenantContext $tenants, private readonly RlsBootstrapper $rls) {}

    public function handle(Request $request, Closure $next)
    {
        $host = $request->getHost();
        $base = config('vibesaas.tenant_domain', 'localhost');
        $slug = str($host)->before('.'.$base)->toString();
        if ($host !== $base && $slug !== $host) {
            $tenant = Tenant::query()->where('slug', $slug)->first();
            $this->tenants->set($tenant);
            $this->rls->apply($tenant?->getKey());
        }

        return $next($request);
    }
}
