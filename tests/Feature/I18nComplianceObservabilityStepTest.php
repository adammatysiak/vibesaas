<?php

use App\Core\Ai\BaseTenantAgent;
use App\Core\Tenancy\TenantContext;
use App\Models\User;
use App\Modules\Directory\Models\Tenant;
use App\Modules\I18n\Ai\Agents\TranslationAgent;
use App\Modules\I18n\Models\TranslationReview;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Laravel\Ai\Ai;
use Laravel\Ai\Contracts\Agent;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Permission;

function step11_makeTenantUser(array $permissions): array
{
    $tenant = Tenant::query()->create([
        'id' => (string) Str::uuid(),
        'name' => 'Step11 Tenant',
        'slug' => 'step11-'.Str::lower(Str::random(6)),
        'default_locale' => 'en',
    ]);

    $user = User::query()->withoutGlobalScopes()->create([
        'name' => 'Step11 User',
        'email' => Str::lower(Str::random(8)).'@example.test',
        'password' => bcrypt('secret'),
        'tenant_id' => $tenant->id,
        'locale' => 'en',
    ]);

    $user->tenants()->syncWithoutDetaching([$tenant->id]);

    foreach ($permissions as $permission) {
        Permission::findOrCreate($permission, 'web');
    }

    $user->givePermissionTo($permissions);

    return [$tenant, $user];
}

it('resolves locales and runs AI translation review with approval publish', function (): void {
    [$tenant, $user] = step11_makeTenantUser(['i18n.view', 'i18n.manage', 'i18n.translate']);

    Sanctum::actingAs($user);

    $langPath = storage_path('framework/testing/lang-'.Str::lower(Str::random(8)));
    config()->set('vibesaas.lang_path', $langPath);
    File::deleteDirectory($langPath);

    TranslationAgent::fake([
        '{"portal.title":"Portal Cliente"}',
    ]);

    $this->getJson("http://{$tenant->slug}.localhost/api/i18n/context?locale=de")
        ->assertOk()
        ->assertJsonPath('resolved_locale', 'de');

    $this->patchJson("http://{$tenant->slug}.localhost/api/i18n/me/locale", [
        'locale' => 'pl',
    ])
        ->assertOk()
        ->assertJsonPath('data.locale', 'pl');

    $this->patchJson("http://{$tenant->slug}.localhost/api/i18n/tenant/locale", [
        'locale' => 'fr',
    ])
        ->assertOk()
        ->assertJsonPath('data.default_locale', 'fr');

    $reviewResponse = $this->postJson("http://{$tenant->slug}.localhost/api/i18n/translation-reviews", [
        'source_locale' => 'en',
        'target_locales' => ['es'],
        'keys' => ['portal.title' => 'Customer Portal'],
    ])->assertCreated();

    $reviewId = $reviewResponse->json('data.id');
    $review = TranslationReview::query()->findOrFail($reviewId);

    expect($review->proposals['es']['portal.title'] ?? null)->toBe('Portal Cliente');

    $this->patchJson("http://{$tenant->slug}.localhost/api/i18n/translation-reviews/{$reviewId}/approve")
        ->assertOk()
        ->assertJsonPath('data.status', 'approved');

    $file = "{$langPath}/es/app.php";
    expect(is_file($file))->toBeTrue();

    /** @var array<string,mixed> $translations */
    $translations = require $file;

    expect(data_get($translations, 'portal.title'))->toBe('Portal Cliente');
});

it('records compliance consent, updates residency, exports, and forgets user data', function (): void {
    [$tenant, $user] = step11_makeTenantUser([
        'compliance.view',
        'compliance.manage',
        'compliance.export',
        'compliance.forget',
    ]);

    Sanctum::actingAs($user);

    $this->postJson("http://{$tenant->slug}.localhost/api/compliance/consents", [
        'category' => 'cookies',
        'granted' => true,
        'data' => ['source' => 'banner'],
    ])
        ->assertCreated()
        ->assertJsonPath('data.category', 'cookies')
        ->assertJsonPath('data.granted', true);

    $this->patchJson("http://{$tenant->slug}.localhost/api/compliance/tenant/residency", [
        'data_residency' => 'eu',
    ])
        ->assertOk()
        ->assertJsonPath('data.data_residency', 'eu');

    $this->getJson("http://{$tenant->slug}.localhost/api/compliance/exports/{$user->id}")
        ->assertOk()
        ->assertJsonPath('data.user.email', $user->email)
        ->assertJsonPath('data.csv.user', fn (string $csv): bool => str_contains($csv, 'email'));

    $this->postJson("http://{$tenant->slug}.localhost/api/compliance/forget/{$user->id}")
        ->assertOk()
        ->assertJsonPath('status', 'anonymized');

    expect($user->fresh()->email)->toStartWith('deleted+');
});

it('writes zip bundles through compliance export command', function (): void {
    [$tenant, $user] = step11_makeTenantUser(['compliance.view']);

    app(TenantContext::class)->set($tenant);

    $outputPath = 'storage/app/test-exports-'.Str::lower(Str::random(6));
    $absolutePath = base_path($outputPath);
    File::deleteDirectory($absolutePath);

    $this->artisan("compliance:export {$user->id} --path={$outputPath}")
        ->assertSuccessful();

    if (class_exists(\ZipArchive::class)) {
        $zipPath = "{$absolutePath}/user-{$user->id}.zip";
        expect(is_file($zipPath))->toBeTrue();
    } else {
        $jsonPath = "{$absolutePath}/user-{$user->id}.json";
        expect(is_file($jsonPath))->toBeTrue();
    }
});

it('captures AI prompt trace events in activity logs for observability', function (): void {
    [$tenant, $user] = step11_makeTenantUser(['compliance.view']);
    app(TenantContext::class)->set($tenant);

    $agent = new class extends BaseTenantAgent implements Agent
    {
        public function instructions(): string
        {
            return 'Reply with a short acknowledgment.';
        }
    };

    Ai::fakeAgent($agent::class, ['ok']);

    $agent->forUser($user)->prompt('ping');

    $this->assertDatabaseHas('activity_logs', [
        'tenant_id' => $tenant->id,
        'event' => 'ai.prompt.started',
    ]);

    $this->assertDatabaseHas('activity_logs', [
        'tenant_id' => $tenant->id,
        'event' => 'ai.prompt.completed',
    ]);
});
