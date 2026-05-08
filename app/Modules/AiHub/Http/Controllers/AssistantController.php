<?php

namespace App\Modules\AiHub\Http\Controllers;

use App\Core\Ai\ModuleAgentRegistry;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AssistantController
{
    public function index(ModuleAgentRegistry $registry): Response
    {
        return Inertia::render('AiHub/Assistant', [
            'agents' => $registry->agents(),
            'tools' => $registry->tools(),
        ]);
    }

    public function chat(Request $request): array
    {
        $validated = $request->validate(['message' => ['required', 'string']]);

        return [
            'reply' => 'AI runtime is wired through laravel/ai agents. Select a module agent to execute: '.$validated['message'],
        ];
    }
}
