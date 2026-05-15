<?php

namespace App\Core\Tenancy;

use Closure;

/**
 * Queue job middleware. Restores the captured tenant context before the job handles,
 * and clears it afterwards so workers don't leak tenants between jobs.
 */
class RestoreTenantMiddleware
{
    public function handle(object $job, Closure $next): mixed
    {
        if (
            in_array(TenantAwareJob::class, class_uses_recursive($job), true)
            && method_exists($job, 'restoreTenant')
        ) {
            $job->restoreTenant();
        }

        try {
            return $next($job);
        } finally {
            app(TenantContext::class)->set(null);
            app(RlsBootstrapper::class)->apply(null);
        }
    }
}
