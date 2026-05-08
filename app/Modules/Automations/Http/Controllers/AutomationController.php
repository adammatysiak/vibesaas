<?php

namespace App\Modules\Automations\Http\Controllers;

use App\Modules\Automations\Models\AutomationWorkflow;
use Inertia\Inertia;
use Inertia\Response;

class AutomationController
{
    public function index(): Response
    {
        return Inertia::render('Automations/Index', [
            'workflows' => AutomationWorkflow::query()->latest()->get(['id', 'name', 'trigger', 'enabled', 'last_ran_at']),
        ]);
    }
}
