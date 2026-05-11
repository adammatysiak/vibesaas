<?php

use App\Core\Tenancy\TenantContext;
use App\Modules\Crm\Models\Contact;
use App\Modules\Directory\Models\Tenant;
use Illuminate\Support\Str;

beforeEach(function (): void {
    $this->tenantA = Tenant::query()->create(['id' => (string) Str::uuid(), 'name' => 'A', 'slug' => 'a']);
    $this->tenantB = Tenant::query()->create(['id' => (string) Str::uuid(), 'name' => 'B', 'slug' => 'b']);
});

it('auto-fills tenant_id on create from TenantContext', function () {
    app(TenantContext::class)->set($this->tenantA);

    $contact = Contact::query()->create(['name' => 'Auto-tenanted']);

    expect($contact->tenant_id)->toBe($this->tenantA->id);
})->group('tenant-isolation');

it('blocks cross-tenant reads via the global scope', function () {
    app(TenantContext::class)->set($this->tenantA);
    Contact::query()->create(['name' => 'A-visible']);

    app(TenantContext::class)->set($this->tenantB);
    Contact::query()->create(['name' => 'B-visible']);

    expect(Contact::query()->pluck('name')->all())->toBe(['B-visible']);

    app(TenantContext::class)->set($this->tenantA);
    expect(Contact::query()->pluck('name')->all())->toBe(['A-visible']);
})->group('tenant-isolation');

it('cannot read another tenant record by primary key', function () {
    app(TenantContext::class)->set($this->tenantA);
    $contact = Contact::query()->create(['name' => 'private-to-A']);

    app(TenantContext::class)->set($this->tenantB);
    expect(Contact::query()->find($contact->id))->toBeNull();
})->group('tenant-isolation');
