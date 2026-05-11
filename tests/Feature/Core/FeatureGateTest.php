<?php

use App\Core\Rbac\FeatureGate;
use App\Core\Tenancy\TenantContext;
use App\Models\User;
use App\Modules\Directory\Models\Tenant;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

beforeEach(function (): void {
    $this->tenant = Tenant::query()->create([
        'id' => (string) Str::uuid(),
        'name' => 'T',
        'slug' => 't',
        'features' => ['crm.beta' => true],
    ]);
    app(TenantContext::class)->set($this->tenant);
});

it('returns true for a feature flag enabled on the tenant', function () {
    expect(app(FeatureGate::class)->feature('crm.beta'))->toBeTrue()
        ->and(app(FeatureGate::class)->feature('crm.alpha'))->toBeFalse();
});

it('falls back to a user permission when the flag is off', function () {
    Permission::findOrCreate('crm.contacts.view', 'web');
    $user = User::query()->create([
        'name' => 'Op',
        'email' => 'op@example.test',
        'password' => bcrypt('x'),
        'tenant_id' => $this->tenant->id,
    ]);
    $user->givePermissionTo('crm.contacts.view');

    expect(app(FeatureGate::class)->allows('crm.contacts.view', $user))->toBeTrue();
});

it('bypasses everything for the super-admin role', function () {
    Role::findOrCreate(FeatureGate::SUPER_ADMIN_ROLE, 'web');
    $user = User::query()->create([
        'name' => 'Boss',
        'email' => 'boss@example.test',
        'password' => bcrypt('x'),
        'tenant_id' => $this->tenant->id,
    ]);
    $user->assignRole(FeatureGate::SUPER_ADMIN_ROLE);

    expect(app(FeatureGate::class)->allows('anything.you.like', $user))->toBeTrue();
});
