<?php

namespace App\Core\Workflows;

use Illuminate\Support\Collection;

class WorkflowEngine
{
    public function run(iterable $actions, array $context = []): Collection
    {
        return collect($actions)->map(fn (WorkflowAction $action) => $action->handle($context));
    }
}
