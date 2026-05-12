<?php

namespace App\Modules\Auth\Http\Controllers;

use App\Modules\Auth\Services\SamlHook;
use Illuminate\Http\JsonResponse;

class SamlMetadataController
{
    public function __invoke(SamlHook $hook): JsonResponse
    {
        return response()->json($hook->metadata());
    }
}
