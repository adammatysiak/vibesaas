<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class ComplianceForgetCommand extends Command
{
    protected $signature = 'compliance:forget {user}';

    protected $description = 'Anonymize a user for right-to-be-forgotten workflows.';

    public function handle(): int
    {
        $user = User::query()->findOrFail($this->argument('user'));
        $hash = hash('sha256', $user->email);
        $user->forceFill([
            'name' => 'Deleted User',
            'email' => "deleted+{$hash}@example.invalid",
            'password' => Hash::make(str()->random(64)),
        ])->save();

        $this->info("User {$user->id} anonymized.");

        return self::SUCCESS;
    }
}
