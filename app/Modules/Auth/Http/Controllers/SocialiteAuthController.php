<?php

namespace App\Modules\Auth\Http\Controllers;

use App\Core\Tenancy\TenantContext;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Contracts\Provider as SocialiteProvider;
use Laravel\Socialite\Facades\Socialite;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Throwable;

class SocialiteAuthController
{
    public function redirect(string $provider): RedirectResponse
    {
        $this->assertProviderConfigured($provider);

        return Socialite::driver($provider)->redirect();
    }

    public function callback(string $provider): RedirectResponse
    {
        $this->assertProviderConfigured($provider);
        $driver = Socialite::driver($provider);

        try {
            $oauthUser = $this->resolveUser($driver);
        } catch (Throwable $exception) {
            abort(422, $exception->getMessage());
        }

        $email = Str::lower((string) $oauthUser->getEmail());

        abort_if($email === '', 422, 'Social provider did not return an email address.');

        $name = (string) ($oauthUser->getName() ?: Str::before($email, '@'));
        $tenant = app(TenantContext::class)->get();

        $user = User::query()
            ->withoutGlobalScopes()
            ->firstWhere('email', $email);

        if ($user === null) {
            $user = User::query()->withoutGlobalScopes()->create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make(Str::random(40)),
                'tenant_id' => $tenant?->getKey(),
            ]);
        }

        if ($tenant !== null) {
            $user->tenants()->syncWithoutDetaching([$tenant->getKey()]);

            if ($user->tenant_id !== $tenant->getKey()) {
                $user->forceFill(['tenant_id' => $tenant->getKey()])->save();
            }
        }

        Auth::login($user, true);

        return redirect()->intended(route('portal.dashboard'));
    }

    private function assertProviderConfigured(string $provider): void
    {
        $config = config("services.{$provider}");

        abort_if(! is_array($config) || empty($config['client_id'] ?? null), 404, 'Unsupported provider.');
    }

    private function resolveUser(SocialiteProvider $provider): \Laravel\Socialite\Contracts\User
    {
        return $provider->user();
    }
}
