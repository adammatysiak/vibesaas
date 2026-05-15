<?php

namespace App\Console\Commands;

use App\Core\Compliance\GdprExporter;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use ZipArchive;

class ComplianceExportCommand extends Command
{
    protected $signature = 'compliance:export {user} {--path=storage/app/exports}';

    protected $description = 'Export user data as a GDPR-ready ZIP bundle (JSON + CSV).';

    public function handle(GdprExporter $exporter): int
    {
        $user = User::query()->findOrFail($this->argument('user'));
        $pathOption = $this->option('path');
        $dir = base_path(is_string($pathOption) ? $pathOption : 'storage/app/exports');
        File::ensureDirectoryExists($dir);
        $bundle = $exporter->export($user);

        if (! class_exists(ZipArchive::class)) {
            $jsonPath = $dir."/user-{$user->id}.json";
            File::put($jsonPath, json_encode($bundle, JSON_PRETTY_PRINT) ?: '{}');
            $this->warn('ZipArchive extension not available. Wrote JSON fallback only.');
            $this->info("Export written for user {$user->id}: {$jsonPath}");

            return self::SUCCESS;
        }

        $zipPath = $dir."/user-{$user->id}.zip";
        $zip = new ZipArchive;
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            $this->error('Unable to create GDPR export zip file.');

            return self::FAILURE;
        }

        $zip->addFromString('bundle.json', json_encode($bundle, JSON_PRETTY_PRINT) ?: '{}');

        $csvBundle = $bundle['csv'] ?? [];
        if (! is_array($csvBundle)) {
            $csvBundle = [];
        }

        foreach ($csvBundle as $name => $csv) {
            if (! is_string($name) || ! is_string($csv)) {
                continue;
            }

            $zip->addFromString("{$name}.csv", $csv);
        }

        $zip->close();

        $this->info("Export written for user {$user->id}: {$zipPath}");

        return self::SUCCESS;
    }
}
