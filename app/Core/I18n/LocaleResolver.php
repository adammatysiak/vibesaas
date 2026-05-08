<?php

namespace App\Core\I18n;

use App\Core\Tenancy\TenantContext;
use Illuminate\Http\Request;

class LocaleResolver
{
    public function resolve(Request $request): string
    {
        $userLocale = $request->user()?->getAttribute('locale');
        $tenantLocale = app(TenantContext::class)->get()?->getAttribute('default_locale');

        return $request->query('locale') ?? $userLocale ?? $tenantLocale ?? config('vibesaas.default_locale', 'en');
    }
}
