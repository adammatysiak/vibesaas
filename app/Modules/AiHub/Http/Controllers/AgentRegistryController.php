<?php

namespace App\Modules\AiHub\Http\Controllers;

use App\Core\Ai\ModuleAgentRegistry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AgentRegistryController
{
    public function __invoke(Request $request, ModuleAgentRegistry $registry): JsonResponse
    {
        $user = $request->user();

        abort_if($user === null, 401);
        abort_unless($user->can('aihub.view') || $user->can('aihub.manage'), 403);

        return response()->json([
            'agents' => $registry->agents(),
            'tools' => $registry->tools(),
        ]);
    }
}

