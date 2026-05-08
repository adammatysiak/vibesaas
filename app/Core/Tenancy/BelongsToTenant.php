<?php

namespace App\Core\Tenancy;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;

trait BelongsToTenant
{
    public static function bootBelongsToTenant(): void
    {
        static::creating(function (Model $model): void {
            if (! $model->getAttribute('tenant_id')) {
                $model->setAttribute('tenant_id', App::make(TenantContext::class)->id());
            }
        });
        static::addGlobalScope('tenant', function (Builder $builder): void {
            $tenantId = App::make(TenantContext::class)->id();
            if ($tenantId) {
                $builder->where($builder->getModel()->getTable().'.tenant_id', $tenantId);
            }
        });
    }
}
