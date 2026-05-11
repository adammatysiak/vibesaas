<?php

use App\Core\Encryption\DerivedKeyKmsAdapter;
use App\Core\Encryption\EncryptionService;
use App\Core\Tenancy\TenantContext;
use App\Modules\Directory\Models\Tenant;
use Illuminate\Support\Str;

beforeEach(function (): void {
    $this->tenantA = Tenant::query()->create(['id' => (string) Str::uuid(), 'name' => 'A', 'slug' => 'a']);
    $this->tenantB = Tenant::query()->create(['id' => (string) Str::uuid(), 'name' => 'B', 'slug' => 'b']);
});

it('round-trips ciphertext under the same tenant key', function () {
    app(TenantContext::class)->set($this->tenantA);
    $svc = app(EncryptionService::class);

    $ct = $svc->encrypt('hello world');

    expect($ct)->not->toBe('hello world')
        ->and($svc->decrypt($ct))->toBe('hello world');
});

it('refuses to decrypt another tenant\'s ciphertext', function () {
    $svc = app(EncryptionService::class);

    app(TenantContext::class)->set($this->tenantA);
    $ct = $svc->encrypt('cross-tenant secret');

    app(TenantContext::class)->set($this->tenantB);
    $svc->decrypt($ct);
})->throws(RuntimeException::class);

it('derives stable per-tenant DEKs from APP_KEY', function () {
    $kms = new DerivedKeyKmsAdapter('base64:'.base64_encode(str_repeat('k', 32)));

    expect(bin2hex($kms->dek('tenant-x')))->toBe(bin2hex($kms->dek('tenant-x')))
        ->and($kms->dek('tenant-x'))->not->toBe($kms->dek('tenant-y'));
});

it('computes a tenant-scoped deterministic hash', function () {
    $svc = app(EncryptionService::class);
    app(TenantContext::class)->set($this->tenantA);
    $h1 = $svc->deterministicHash('Alice@example.com');

    app(TenantContext::class)->set($this->tenantA);
    $h2 = $svc->deterministicHash('alice@example.com');

    app(TenantContext::class)->set($this->tenantB);
    $h3 = $svc->deterministicHash('alice@example.com');

    expect($h1)->toBe($h2)->and($h1)->not->toBe($h3);
});
