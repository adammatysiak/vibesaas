<?php

namespace App\Console\Commands;

use App\Core\Compliance\GdprEraser;
use App\Models\User;
use Illuminate\Console\Command;

class ComplianceForgetCommand extends Command
{
    protected $signature = 'compliance:forget {user}';

    protected $description = 'Anonymize a user for right-to-be-forgotten workflows.';

    public function handle(GdprEraser $eraser): int
    {
        $user = User::query()->findOrFail($this->argument('user'));
        $eraser->erase($user);
        $this->info("User {$user->id} anonymized.");

        return self::SUCCESS;
    }
}
