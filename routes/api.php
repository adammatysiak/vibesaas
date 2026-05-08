<?php

use App\Core\Api\OpenApiExporter;
use Illuminate\Support\Facades\Route;

Route::get('/health', fn () => ['ok' => true, 'app' => 'vibesaas']);
Route::get('/docs/openapi.json', fn (OpenApiExporter $exporter) => $exporter->export());
