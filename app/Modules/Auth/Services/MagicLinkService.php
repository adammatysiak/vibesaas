<?php

namespace App\Modules\Auth\Services;

use App\Modules\Auth\Models\MagicLoginToken;
use Illuminate\Support\Str;

class MagicLinkService
{
    public function issue(string $email): MagicLoginToken
    {
        return MagicLoginToken::query()->create([
            'email' => $email,
            'token' => Str::random(64),
            'expires_at' => now()->addMinutes(15),
        ]);
    }

    public function consume(string $token): ?string
    {
        $record = MagicLoginToken::query()
            ->where('token', $token)
            ->whereNull('used_at')
            ->where('expires_at', '>', now())
            ->first();

        if (! $record) {
            return null;
        }

        $record->update(['used_at' => now()]);

        return $record->email;
    }
}
