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
        $this->app->singleton(ConversationStore::class, fn () => new TenantConversationStore(
            config('ai.conversations.connection'),
            $this->app->make(TenantContext::class),
        ));

        $this->app->singleton(KmsAdapter::class, fn () => new DerivedKeyKmsAdapter((string) config('app.key')));
        $this->app->singleton(EncryptionService::class);
    }

    public function boot(): void
    {
        //
    }
}
