<?php

return [
    'name' => env('APP_NAME', 'vibesaas'),
    'tenant_domain' => env('TENANT_DOMAIN', 'localhost'),
    'local_ai_fallback' => [
        'provider' => env('AI_LOCAL_PROVIDER', env('AI_PROVIDER', 'ollama')),
        'model' => env('AI_LOCAL_MODEL', env('AI_MODEL', 'llama3.1:8b')),
    ],
    'platform_ai_fallback' => [
        'provider' => env('AI_FALLBACK_PROVIDER', 'openai'),
        'model' => env('AI_FALLBACK_MODEL', 'gpt-5.5-instant'),
    ],
    'ai_cache_store' => env('AI_PROMPT_CACHE_STORE', 'redis'),
    'ai_cache_ttl' => env('AI_PROMPT_CACHE_TTL', 86400),
    'ai_monthly_token_budget' => (int) env('AI_MONTHLY_TOKEN_BUDGET', 0),
    'locales' => ['en', 'es', 'fr', 'de', 'pl'],
    'default_locale' => env('APP_LOCALE', 'en'),
    'lang_path' => base_path('lang'),
    'audit_retention_days' => env('AUDIT_RETENTION_DAYS', 365),
    'audit_hash_chain_enabled' => env('AUDIT_HASH_CHAIN_ENABLED', true),
    'modules_path' => app_path('Modules'),
];
