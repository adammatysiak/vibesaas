<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Laravel\Fortify\Actions\RedirectIfTwoFactorAuthenticatable;
use Laravel\Fortify\Fortify;
use Inertia\Inertia;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Fortify::loginView(fn () => Inertia::render('Auth/Login'));
        Fortify::registerView(fn () => Inertia::render('Auth/Register'));
        Fortify::twoFactorChallengeView(fn () => Inertia::render('Auth/TwoFactorChallenge'));

        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);
        Fortify::redirectUserForTwoFactorAuthenticationUsing(RedirectIfTwoFactorAuthenticatable::class);

        RateLimiter::for('login', function (Request $request) {
            $usernameInput = $request->input(Fortify::username());
            $username = is_string($usernameInput) ? $usernameInput : '';
            $ip = $request->ip() ?? 'unknown';
            $throttleKey = Str::transliterate(Str::lower($username).'|'.$ip);

            return Limit::perMinute(5)->by($throttleKey);
        });

        RateLimiter::for('two-factor', function (Request $request) {
            $loginId = $request->session()->get('login.id');
            $key = is_string($loginId) && $loginId !== '' ? $loginId : 'unknown';

            return Limit::perMinute(5)->by($key);
        });

        RateLimiter::for('passkeys', function (Request $request) {
            $credentialIdInput = $request->input('credential.id');
            $credentialId = is_string($credentialIdInput) && $credentialIdInput !== '' ? $credentialIdInput : null;
            $ip = $request->ip() ?? 'unknown';

            return Limit::perMinute(10)->by(
                ($credentialId ?? $request->session()->getId()).'|'.$ip
            );
        });
    }
}
