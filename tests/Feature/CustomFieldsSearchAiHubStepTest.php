<?php

use App\Core\Tenancy\TenantContext;
use App\Models\User;
use App\Modules\AiHub\Ai\Agents\TenantAssistantAgent;
use App\Modules\AiHub\Models\MutationApproval;
use App\Modules\Crm\Models\Contact;
use App\Modules\CustomFields\Services\CustomFieldManager;
use App\Modules\Directory\Models\Tenant;
use App\Modules\Search\Services\SearchIndexer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Permission;

function step6_makeTenantUser(array $permissions): array
{
    $tenant = Tenant::query()->create([
        'id' => (string) Str::uuid(),
        'name' => 'Acme '.Str::random(4),
        'slug' => 'acme-'.Str::lower(Str::random(5)),
    ]);

    $user = User::query()->withoutGlobalScopes()->create([
        'name' => 'Step6 User',
        'email' => Str::lower(Str::random(8)).'@example.test',
        'password' => bcrypt('secret'),
        'tenant_id' => $tenant->id,
    ]);

    $user->tenants()->syncWithoutDetaching([$tenant->id]);

    foreach ($permissions as $permission) {
        Permission::findOrCreate($permission, 'web');
    }

    $user->givePermissionTo($permissions);

    return [$tenant, $user];
}

it('defines and validates tenant custom fields through the step-6 API', function () {
    [$tenant, $user] = step6_makeTenantUser(['customfields.view', 'customfields.manage']);

    Sanctum::actingAs($user);

    $this->postJson("http://{$tenant->slug}.localhost/api/custom-fields/definitions", [
        'entity' => 'contacts',
        'key' => 'priority',
        'type' => 'integer',
        'rules' => ['required', 'integer', 'min:1'],
        'indexed' => true,
    ])
        ->assertCreated()
        ->assertJsonPath('data.name', 'contacts.priority')
        ->assertJsonPath('data.indexed', true);

    $this->postJson("http://{$tenant->slug}.localhost/api/custom-fields/validate", [
        'entity' => 'contacts',
        'fields' => ['priority' => 3],
    ])
        ->assertOk()
        ->assertJsonPath('validated.priority', 3)
        ->assertJsonPath('indexed.priority', 3);

    $this->postJson("http://{$tenant->slug}.localhost/api/custom-fields/validate", [
        'entity' => 'contacts',
        'fields' => ['priority' => 0],
    ])->assertUnprocessable();
});

it('indexes tenant search documents with indexed custom fields', function () {
    [$tenant, $user] = step6_makeTenantUser(['search.view', 'search.manage']);

    app(TenantContext::class)->set($tenant);

    app(CustomFieldManager::class)->define(
        entity: 'contacts',
        key: 'priority',
        type: 'string',
        rules: ['required', 'string'],
        indexed: true,
    );

    $contact = Contact::query()->create([
        'name' => 'Ada Lovelace',
        'status' => 'active',
        'data' => ['custom_fields' => ['priority' => 'vip']],
    ]);

    $document = app(SearchIndexer::class)->index($contact, 'Important customer profile');

    expect(data_get($document->metadata, 'custom_fields.priority'))->toBe('vip')
        ->and($document->content)->toContain('priority: vip');

    Sanctum::actingAs($user);

    $this->getJson("http://{$tenant->slug}.localhost/api/search/documents?query=vip")
        ->assertOk()
        ->assertJsonPath('data.0.metadata.custom_fields.priority', 'vip');
});

it('stores encrypted tenant BYOK credentials and exposes safe metadata only', function () {
    [$tenant, $user] = step6_makeTenantUser(['aihub.view', 'aihub.manage']);

    Sanctum::actingAs($user);

    $this->postJson("http://{$tenant->slug}.localhost/api/ai/credentials", [
        'provider' => 'openai',
        'api_key' => 'sk-step6-secret',
        'default_model' => 'gpt-5.5-instant',
        'enabled' => true,
    ])
        ->assertCreated()
        ->assertJsonPath('data.provider', 'openai')
        ->assertJsonPath('data.has_key', true);

    $stored = DB::table('tenant_ai_credentials')
        ->where('tenant_id', $tenant->id)
        ->where('provider', 'openai')
        ->first();

    expect($stored)->not->toBeNull()
        ->and($stored->encrypted_key)->not->toBe('sk-step6-secret');

    $this->getJson("http://{$tenant->slug}.localhost/api/ai/credentials")
        ->assertOk()
        ->assertJsonPath('data.0.provider', 'openai')
        ->assertJsonPath('data.0.has_key', true);
});

it('supports registry browsing, approval actions, and assistant replies for step 6', function () {
    [$tenant, $user] = step6_makeTenantUser(['aihub.view', 'aihub.manage']);

    app(TenantContext::class)->set($tenant);

    $approval = MutationApproval::query()->create([
        'tenant_id' => $tenant->id,
        'user_id' => $user->id,
        'tool' => 'App\\Modules\\Crm\\Ai\\Tools\\CreateDeal',
        'arguments' => ['name' => 'Priority deal'],
        'status' => 'pending',
    ]);

    Sanctum::actingAs($user);

    $registry = $this->getJson("http://{$tenant->slug}.localhost/api/ai/registry")->assertOk();

    expect($registry->json('agents'))->toContain(TenantAssistantAgent::class);

    $this->patchJson("http://{$tenant->slug}.localhost/api/ai/mutation-approvals/{$approval->id}/approve")
        ->assertOk()
        ->assertJsonPath('data.status', 'approved');

    TenantAssistantAgent::fake(['step 6 assistant reply']);

    $chat = $this->postJson("http://{$tenant->slug}.localhost/api/ai/chat", [
        'message' => 'Summarize this tenant status.',
        'agent' => TenantAssistantAgent::class,
    ])
        ->assertOk()
        ->assertJsonPath('reply', 'step 6 assistant reply');

    expect($chat->json('conversation_id'))->toBeString()->not->toBeEmpty();

    $this->assertDatabaseHas('ai_agent_runs', [
        'tenant_id' => $tenant->id,
        'agent' => TenantAssistantAgent::class,
        'status' => 'completed',
    ]);
});

