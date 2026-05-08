<?php

return [
    'name' => env('APP_NAME', 'vibesaas'),
    'tenant_domain' => env('TENANT_DOMAIN', 'localhost'),
    'platform_ai_fallback' => [
        'provider' => env('AI_FALLBACK_PROVIDER', 'openai'),
        'model' => env('AI_FALLBACK_MODEL', 'gpt-5.5-instant'),
    ],
    'ai_cache_ttl' => env('AI_PROMPT_CACHE_TTL', 86400),
    'locales' => ['en', 'es', 'fr', 'de', 'pl'],
    'default_locale' => env('APP_LOCALE', 'en'),
    'audit_retention_days' => env('AUDIT_RETENTION_DAYS', 365),
    'modules_path' => app_path('Modules'),
];
