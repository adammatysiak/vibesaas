<?php

use App\Core\Ai\BaseTenantAgent;
use App\Core\Ai\Exceptions\TokenBudgetExceededException;
use App\Core\Ai\TenantProviderResolver;
use App\Core\Tenancy\TenantContext;
use App\Models\User;
use App\Modules\AiHub\Models\TenantAiCredential;
use App\Modules\Billing\Models\UsageEvent;
use App\Modules\Directory\Models\Tenant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Laravel\Ai\Contracts\Agent;

beforeEach(function (): void {
    $this->tenant = Tenant::query()->create([
        'id' => (string) Str::uuid(),
        'name' => 'Acme',
        'slug' => 'acme',
    ]);

    app(TenantContext::class)->set($this->tenant);

    config()->set('vibesaas.ai_cache_store', 'array');
    config()->set('vibesaas.ai_monthly_token_budget', 0);
});

it('prefers enabled tenant BYOK credentials when resolving the provider', function () {
    TenantAiCredential::query()->create([
        'tenant_id' => $this->tenant->id,
        'provider' => 'openai',
        'encrypted_key' => 'tenant-openai-key',
        'default_model' => 'gpt-4.1-mini',
        'enabled' => true,
    ]);

    $resolved = app(TenantProviderResolver::class)->resolve();
    $provider = $resolved['provider'];

    expect($resolved)->toMatchArray([
        'model' => 'gpt-4.1-mini',
        'source' => 'tenant',
    ])->and($provider)->toStartWith("tenant-{$this->tenant->id}-openai")
        ->and(config("ai.providers.{$provider}.key"))->toBe('tenant-openai-key');
});

it('falls back to local provider settings when tenant credentials are missing', function () {
    $resolved = app(TenantProviderResolver::class)->resolve();

    expect($resolved)->toMatchArray([
        'provider' => config('vibesaas.local_ai_fallback.provider'),
        'model' => config('vibesaas.local_ai_fallback.model'),
        'source' => 'local-fallback',
    ]);
});

it('uses prompt cache for deterministic non-mutating agent prompts', function () {
    $agent = new class extends BaseTenantAgent implements Agent
    {
        public function instructions(): string
        {
            return 'Echo the request.';
        }
    };

    $agent::fake(['cached reply']);

    $first = $agent->prompt('hello world');
    $second = $agent->prompt('hello world');

    expect($first->text)->toBe('cached reply')
        ->and($second->text)->toBe('cached reply');
});

it('blocks prompts once the monthly token budget is exhausted', function () {
    config()->set('vibesaas.ai_monthly_token_budget', 10);

    UsageEvent::query()->create([
        'tenant_id' => $this->tenant->id,
        'meter' => 'ai.tokens.input',
        'quantity' => 10,
        'metadata' => [],
    ]);

    $agent = new class extends BaseTenantAgent implements Agent
    {
        public function instructions(): string
        {
            return 'Summarize this message.';
        }
    };
    $agent::fake(['this should not be returned']);

    expect(fn () => $agent->prompt('budget check'))
        ->toThrow(TokenBudgetExceededException::class);
});

it('writes tenant scoped conversation rows for remembered conversations', function () {
    $user = User::query()->create([
        'tenant_id' => $this->tenant->id,
        'name' => 'Conversation Tester',
        'email' => 'conversation@example.test',
        'password' => bcrypt('secret'),
    ]);

    $agent = new class extends BaseTenantAgent implements Agent
    {
        public function instructions(): string
        {
            return 'Answer briefly.';
        }
    };
    $agent::fake(['ack']);

    $agent->forUser($user)->prompt('hello');

    $conversation = DB::table('agent_conversations')->first();
    $messageTenants = DB::table('agent_conversation_messages')
        ->pluck('tenant_id')
        ->unique()
        ->values()
        ->all();

    expect($conversation?->tenant_id)->toBe($this->tenant->id)
        ->and($messageTenants)->toBe([$this->tenant->id]);
});
