<?php

namespace App\Http\Middleware;

use App\Core\I18n\LocaleResolver;
use App\Core\Observability\SentryContext;
use App\Core\Tenancy\RlsBootstrapper;
use App\Core\Tenancy\TenantContext;
use App\Modules\Directory\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveTenant
{
    public function __construct(
        private readonly TenantContext $tenants,
        private readonly RlsBootstrapper $rls,
        private readonly LocaleResolver $locales,
        private readonly SentryContext $sentry,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->getHost();
        $baseConfig = config('vibesaas.tenant_domain', 'localhost');
        $base = is_string($baseConfig) && $baseConfig !== '' ? $baseConfig : 'localhost';
        $slug = str($host)->before('.'.$base)->toString();
        $tenant = null;

        if ($host !== $base && $slug !== $host) {
            $tenant = Tenant::query()->where('slug', $slug)->first();
        } elseif ($request->hasSession()) {
            $sessionTenantId = $request->session()->get('tenant_id');
            if (is_string($sessionTenantId) && $sessionTenantId !== '') {
                $tenant = Tenant::query()->find($sessionTenantId);
            }
        }

        if ($tenant === null && $request->user()?->tenant_id) {
            $tenant = Tenant::query()->find($request->user()->tenant_id);
        }

        $tenantKey = $tenant?->getKey();
        $tenantId = is_string($tenantKey) ? $tenantKey : (is_int($tenantKey) ? (string) $tenantKey : null);

        $this->tenants->set($tenant);
        $this->rls->apply($tenantId);
        app()->setLocale($this->locales->resolve($request));
        $this->sentry->applyTenantTag($tenantId);

        return $next($request);
    }
}
