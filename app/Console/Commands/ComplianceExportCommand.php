<?php

namespace App\Console\Commands;

use App\Core\Compliance\GdprExporter;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class ComplianceExportCommand extends Command
{
    protected $signature = 'compliance:export {user} {--path=storage/app/exports}';

    protected $description = 'Export user data as a GDPR-ready JSON bundle.';

    public function handle(GdprExporter $exporter): int
    {
        $user = User::query()->findOrFail($this->argument('user'));
        $dir = base_path($this->option('path'));
        File::ensureDirectoryExists($dir);
        File::put($dir."/user-{$user->id}.json", json_encode($exporter->export($user), JSON_PRETTY_PRINT));
        $this->info("Export written for user {$user->id}.");

        return self::SUCCESS;
    }
}
