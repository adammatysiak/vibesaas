<?php

use App\Core\Tenancy\TenantContext;
use App\Models\User;
use App\Modules\Billing\Models\BillingPlan;
use App\Modules\Directory\Models\Tenant;
use Illuminate\Support\Str;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Permission;

it('issues and consumes tenant-scoped magic links', function () {
    $tenant = Tenant::query()->create([
        'id' => (string) Str::uuid(),
        'name' => 'Acme',
        'slug' => 'acme',
    ]);

    $response = $this
        ->postJson('http://acme.localhost/api/auth/magic-link', ['email' => 'magic@example.test'])
        ->assertCreated();

    $token = $response->json('token');

    expect($token)->toBeString()->not->toBeEmpty();

    $this
        ->get("http://acme.localhost/auth/magic-link/{$token}")
        ->assertRedirect('/portal');

    $user = User::query()->withoutGlobalScopes()->firstWhere('email', 'magic@example.test');

    expect($user)->not->toBeNull()
        ->and($user->tenant_id)->toBe($tenant->id);

    $this->assertDatabaseHas('tenant_user', [
        'tenant_id' => $tenant->id,
        'user_id' => $user->id,
    ]);

    $this->assertDatabaseHas('magic_login_tokens', [
        'tenant_id' => $tenant->id,
        'email' => 'magic@example.test',
    ]);
});

it('accepts tenant invitations and allows switching to member tenants', function () {
    $tenantA = Tenant::query()->create(['id' => (string) Str::uuid(), 'name' => 'Alpha', 'slug' => 'alpha']);
    $tenantB = Tenant::query()->create(['id' => (string) Str::uuid(), 'name' => 'Beta', 'slug' => 'beta']);
    $tenantC = Tenant::query()->create(['id' => (string) Str::uuid(), 'name' => 'Gamma', 'slug' => 'gamma']);

    Permission::findOrCreate('directory.manage', 'web');
    Permission::findOrCreate('tenants.invite', 'web');

    $inviter = User::query()->withoutGlobalScopes()->create([
        'name' => 'Inviter',
        'email' => 'inviter@example.test',
        'password' => bcrypt('secret'),
        'tenant_id' => $tenantB->id,
    ]);
    $inviter->givePermissionTo(['directory.manage', 'tenants.invite']);

    Sanctum::actingAs($inviter);

    $inviteResponse = $this
        ->postJson('http://beta.localhost/api/directory/invitations', [
            'email' => 'invitee@example.test',
            'role' => 'member',
        ])
        ->assertCreated();

    $invitee = User::query()->withoutGlobalScopes()->create([
        'name' => 'Invitee',
        'email' => 'invitee@example.test',
        'password' => bcrypt('secret'),
        'tenant_id' => $tenantA->id,
    ]);

    Sanctum::actingAs($invitee);

    app(TenantContext::class)->set(null);

    $token = $inviteResponse->json('token');

    $this
        ->postJson("http://beta.localhost/api/directory/invitations/{$token}/accept")
        ->assertOk()
        ->assertJsonPath('tenant_id', $tenantB->id);

    $invitee->refresh();

    expect($invitee->tenant_id)->toBe($tenantB->id);

    $this->assertDatabaseHas('tenant_user', [
        'tenant_id' => $tenantB->id,
        'user_id' => $invitee->id,
    ]);

    $invitee->tenants()->syncWithoutDetaching([$tenantC->id]);

    Sanctum::actingAs($invitee);

    $this
        ->postJson("http://beta.localhost/api/directory/tenants/{$tenantC->id}/switch")
        ->assertOk()
        ->assertJsonPath('tenant_id', $tenantC->id);

    expect($invitee->fresh()->tenant_id)->toBe($tenantC->id);
});

it('lists active billing plans and records usage events with user tenant fallback', function () {
    $tenant = Tenant::query()->create([
        'id' => (string) Str::uuid(),
        'name' => 'Acme',
        'slug' => 'acme',
    ]);

    $user = User::query()->withoutGlobalScopes()->create([
        'name' => 'Billing User',
        'email' => 'billing@example.test',
        'password' => bcrypt('secret'),
        'tenant_id' => $tenant->id,
    ]);

    BillingPlan::query()->create([
        'name' => 'Starter',
        'slug' => 'starter',
        'trial_days' => 14,
        'active' => true,
        'features' => ['crm'],
    ]);

    BillingPlan::query()->create([
        'name' => 'Legacy',
        'slug' => 'legacy',
        'trial_days' => 0,
        'active' => false,
        'features' => ['legacy'],
    ]);

    Sanctum::actingAs($user);

    app(TenantContext::class)->set(null);

    $this->getJson('/api/billing/plans')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.slug', 'starter');

    $this->postJson('/api/billing/usage-events', [
        'meter' => 'api.requests',
        'quantity' => 2,
    ])
        ->assertCreated()
        ->assertJsonPath('tenant_id', $tenant->id)
        ->assertJsonPath('meter', 'api.requests');

    $this->assertDatabaseHas('usage_events', [
        'tenant_id' => $tenant->id,
        'meter' => 'api.requests',
    ]);
});
