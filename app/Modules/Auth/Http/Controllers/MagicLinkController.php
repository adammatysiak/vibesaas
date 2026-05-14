<?php

namespace App\Modules\Auth\Http\Controllers;

use App\Core\Tenancy\TenantContext;
use App\Models\User;
use App\Modules\Auth\Services\MagicLinkService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class MagicLinkController
{
    public function issue(Request $request, MagicLinkService $magicLinks): JsonResponse
    {
        $payload = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $token = $magicLinks->issue(Str::lower($payload['email']));
        $expiresAt = $token->getAttribute('expires_at');

        $response = [
            'status' => 'queued',
            'expires_at' => $expiresAt instanceof \DateTimeInterface ? $expiresAt->format(DATE_ATOM) : null,
        ];

        if (app()->environment(['local', 'testing'])) {
            $response['token'] = $token->token;
        }

        return response()->json($response, 201);
    }

    public function consume(Request $request, string $token, MagicLinkService $magicLinks): RedirectResponse
    {
        $magicToken = $magicLinks->consume($token);

        abort_if($magicToken === null, 404, 'Magic link is invalid or expired.');

        $email = $magicToken->email;
        $tenant = app(TenantContext::class)->get() ?? $magicToken->tenant;

        $user = User::query()
            ->withoutGlobalScopes()
            ->firstWhere('email', $email);

        if ($user === null) {
            $user = User::query()->withoutGlobalScopes()->create([
                'name' => Str::before($email, '@'),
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
}
