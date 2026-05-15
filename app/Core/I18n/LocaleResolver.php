<?php

namespace App\Core\I18n;

use App\Core\Tenancy\TenantContext;
use Illuminate\Http\Request;

class LocaleResolver
{
    public function resolve(Request $request): string
    {
        $queryLocale = $request->query('locale');
        if (is_string($queryLocale) && $queryLocale !== '') {
            return $queryLocale;
        }

        $userLocale = $request->user()?->getAttribute('locale');
        if (is_string($userLocale) && $userLocale !== '') {
            return $userLocale;
        }

        $tenantLocale = app(TenantContext::class)->get()?->getAttribute('default_locale');
        if (is_string($tenantLocale) && $tenantLocale !== '') {
            return $tenantLocale;
        }

        $defaultLocale = config('vibesaas.default_locale', 'en');

        return is_string($defaultLocale) && $defaultLocale !== '' ? $defaultLocale : 'en';
    }
}
