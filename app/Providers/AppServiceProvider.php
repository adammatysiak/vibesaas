<?php

namespace App\Providers;

use App\Core\Ai\TenantConversationStore;
use App\Core\Encryption\DerivedKeyKmsAdapter;
use App\Core\Encryption\EncryptionMap;
use App\Core\Encryption\EncryptionService;
use App\Core\Encryption\KmsAdapter;
use App\Core\Tenancy\TenantContext;
use Illuminate\Support\ServiceProvider;
use Laravel\Ai\Contracts\ConversationStore;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(TenantContext::class);
        $this->app->singleton(EncryptionMap::class);
        $this->app->singleton(ConversationStore::class, function () {
            $connectionConfig = config('ai.conversations.connection');
            $connection = is_string($connectionConfig) && $connectionConfig !== '' ? $connectionConfig : null;

            return new TenantConversationStore(
                $connection,
                $this->app->make(TenantContext::class),
            );
        });

        $this->app->singleton(KmsAdapter::class, function () {
            $appKey = config('app.key');

            return new DerivedKeyKmsAdapter(is_string($appKey) ? $appKey : '');
        });
        $this->app->singleton(EncryptionService::class);
    }

    public function boot(): void
    {
        //
    }
}
