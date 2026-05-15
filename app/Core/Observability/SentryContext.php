<?php

namespace App\Core\Observability;

use App\Core\Tenancy\TenantContext;
use Sentry\Breadcrumb;
use Sentry\State\Scope;

class SentryContext
{
    /**
     * @return array{tenant_id:string|null}
     */
    public function tags(): array
    {
        return ['tenant_id' => app(TenantContext::class)->id()];
    }

    public function applyTenantTag(?string $tenantId = null): void
    {
        $tenantId ??= app(TenantContext::class)->id();

        \Sentry\configureScope(function (Scope $scope) use ($tenantId): void {
            $scope->setTag('tenant_id', $tenantId ?? 'none');
        });
    }

    /**
     * @param  array<string,mixed>  $data
     */
    public function breadcrumb(string $category, string $message, array $data = [], string $level = Breadcrumb::LEVEL_INFO): void
    {
        $this->applyTenantTag();

        \Sentry\addBreadcrumb($category, $message, $data, $level, Breadcrumb::TYPE_DEFAULT);
    }
}
