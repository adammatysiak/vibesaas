<?php

namespace App\Core\Api;

class OpenApiExporter
{
    /**
     * @return array{
     *   openapi:string,
     *   info:array{title:string,version:string},
     *   paths:array<string,mixed>
     * }
     */
    public function export(): array
    {
        return ['openapi' => '3.1.0', 'info' => ['title' => 'vibesaas API', 'version' => '0.1.0'], 'paths' => []];
    }
}
