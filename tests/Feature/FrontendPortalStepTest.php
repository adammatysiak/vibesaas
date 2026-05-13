<?php

use App\Models\User;
use App\Modules\Directory\Models\Tenant;
use Illuminate\Support\Str;

function step9_inertiaHeaders(): array
{
    return [
        'X-Inertia' => 'true',
        'X-Requested-With' => 'XMLHttpRequest',
    ];
}

function step9_makeTenantUser(): User
{
    $tenant = Tenant::query()->create([
        'id' => (string) Str::uuid(),
        'name' => 'Step9 Tenant',
        'slug' => 'step9-'.Str::lower(Str::random(6)),
    ]);

    return User::query()->withoutGlobalScopes()->create([
        'name' => 'Step9 User',
        'email' => Str::lower(Str::random(8)).'@example.test',
        'password' => bcrypt('secret-pass'),
        'tenant_id' => $tenant->id,
    ]);
}

it('renders auth inertia pages for login and signup', function (): void {
    $this->get('/login', step9_inertiaHeaders())
        ->assertOk()
        ->assertHeader('X-Inertia', 'true')
        ->assertJsonPath('component', 'Auth/Login');

    $this->get('/register', step9_inertiaHeaders())
        ->assertOk()
        ->assertHeader('X-Inertia', 'true')
        ->assertJsonPath('component', 'Auth/Register');
});

it('protects portal routes behind auth middleware', function (): void {
    $routes = ['/portal', '/billing', '/helpdesk', '/onboarding', '/profile', '/security/2fa'];

    foreach ($routes as $route) {
        $this->get($route)->assertRedirect('/login');
    }
});

it('renders portal inertia pages for authenticated users', function (): void {
    $user = step9_makeTenantUser();
    $this->actingAs($user);

    $pages = [
        '/portal' => 'Portal/Dashboard',
        '/billing' => 'Portal/Billing',
        '/helpdesk' => 'Portal/Helpdesk',
        '/onboarding' => 'Portal/Onboarding',
        '/profile' => 'Portal/Profile',
        '/security/2fa' => 'Portal/TwoFactor',
    ];

    foreach ($pages as $route => $component) {
        $this->get($route, step9_inertiaHeaders())
            ->assertOk()
            ->assertHeader('X-Inertia', 'true')
            ->assertJsonPath('component', $component);
    }
});
