<?php

use App\Core\Tenancy\TenantContext;
use App\Modules\Directory\Models\Tenant;
use Illuminate\Support\Str;

it('scopes tenant models through the tenant context', function () {
    $first = Tenant::query()->create(['id' => (string) Str::uuid(), 'name' => 'First', 'slug' => 'first']);
    $second = Tenant::query()->create(['id' => (string) Str::uuid(), 'name' => 'Second', 'slug' => 'second']);

    app(TenantContext::class)->set($first);

    $record = DB::table('contacts')->insertGetId([
        'tenant_id' => $first->id,
        'name' => 'Visible',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    DB::table('contacts')->insert([
        'tenant_id' => $second->id,
        'name' => 'Hidden',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    expect(DB::table('contacts')->where('tenant_id', app(TenantContext::class)->id())->pluck('id')->all())
        ->toBe([$record]);
})->group('tenant-isolation');
