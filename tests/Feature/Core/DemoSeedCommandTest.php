<?php

use App\Models\User;
use App\Modules\Directory\Models\Tenant;

it('seeds repeatable demo tenant data with automations and usage records', function (): void {
    $this->artisan('demo:seed')->assertSuccessful();

    $tenant = Tenant::query()->firstWhere('slug', 'acme');

    expect($tenant)->not->toBeNull();

    $admin = User::query()->withoutGlobalScopes()->firstWhere('email', 'admin@example.com');

    expect($admin)->not->toBeNull()
        ->and($admin->tenant_id)->toBe($tenant->id);

    $this->assertDatabaseHas('tenant_user', [
        'tenant_id' => $tenant->id,
        'user_id' => $admin->id,
    ]);

    $this->assertDatabaseHas('contacts', ['tenant_id' => $tenant->id, 'name' => 'Ada Lovelace']);
    $this->assertDatabaseHas('deals', ['tenant_id' => $tenant->id, 'name' => 'Globex Expansion 2026']);
    $this->assertDatabaseHas('products', ['tenant_id' => $tenant->id, 'name' => 'Vibe CRM Suite']);
    $this->assertDatabaseHas('orders', ['tenant_id' => $tenant->id, 'name' => 'ORD-2026-0001']);
    $this->assertDatabaseHas('tickets', ['tenant_id' => $tenant->id, 'name' => 'Ticket #1001']);
    $this->assertDatabaseHas('automation_workflows', ['tenant_id' => $tenant->id, 'name' => 'Helpdesk Ticket Triage']);
    $this->assertDatabaseHas('usage_events', ['tenant_id' => $tenant->id, 'meter' => 'ai.tokens.input']);
});
