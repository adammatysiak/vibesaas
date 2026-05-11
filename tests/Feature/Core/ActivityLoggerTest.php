<?php

use App\Core\Audit\ActivityLogger;
use App\Core\Tenancy\TenantContext;
use App\Modules\Compliance\Models\ActivityLog;
use App\Modules\Directory\Models\Tenant;
use Illuminate\Support\Str;

beforeEach(function (): void {
    $this->tenantA = Tenant::query()->create(['id' => (string) Str::uuid(), 'name' => 'A', 'slug' => 'a']);
});

it('redacts known sensitive keys, recursively', function () {
    app(TenantContext::class)->set($this->tenantA);

    $row = app(ActivityLogger::class)->log('user.login', [
        'password' => 'p@ssw0rd',
        'nested' => ['Authorization' => 'Bearer xyz', 'safe' => 'ok'],
    ]);

    expect($row->properties)->toMatchArray([
        'password' => '[redacted]',
        'nested' => ['Authorization' => '[redacted]', 'safe' => 'ok'],
    ]);
});

it('chains hashes per tenant', function () {
    app(TenantContext::class)->set($this->tenantA);
    $logger = app(ActivityLogger::class);

    $first = $logger->log('e1');
    $second = $logger->log('e2');

    expect($first->previous_hash)->toBeNull()
        ->and($second->previous_hash)->toBe($first->hash)
        ->and($logger->verify($this->tenantA->id))->toBeNull();
});

it('detects tampering via verify()', function () {
    app(TenantContext::class)->set($this->tenantA);
    $logger = app(ActivityLogger::class);

    $logger->log('a');
    $b = $logger->log('b');

    ActivityLog::query()->whereKey($b->id)->update(['properties' => ['evil' => true]]);

    expect($logger->verify($this->tenantA->id))->toBe((int) $b->id);
});
