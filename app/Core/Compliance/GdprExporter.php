<?php

namespace App\Core\Compliance;

use App\Models\User;

class GdprExporter
{
    public function export(User $user): array
    {
        return ['user' => $user->only(['id', 'name', 'email', 'created_at']), 'generated_at' => now()->toISOString()];
    }
}
