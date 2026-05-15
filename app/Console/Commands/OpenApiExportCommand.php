<?php

namespace App\Console\Commands;

use App\Core\Api\OpenApiExporter;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class OpenApiExportCommand extends Command
{
    protected $signature = 'openapi:export {path=public/docs/openapi.json}';

    protected $description = 'Export the vibesaas OpenAPI document.';

    public function handle(OpenApiExporter $exporter): int
    {
        $path = base_path($this->argument('path'));
        File::ensureDirectoryExists(dirname($path));
        File::put($path, json_encode($exporter->export(), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) ?: '{}');
        $this->info("OpenAPI exported to {$path}");

        return self::SUCCESS;
    }
}
