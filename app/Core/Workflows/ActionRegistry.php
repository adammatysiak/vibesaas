<?php

namespace App\Core\Workflows;

use Closure;
use InvalidArgumentException;

/**
 * Maps a workflow action `type` string to a factory that produces a {@see WorkflowAction}.
 *
 * Modules register their action types in their service provider so workflows defined as
 * JSON in the `automation_workflows.definition` column stay portable and inspectable.
 */
class ActionRegistry
{
    /** @var array<string, Closure(array):WorkflowAction> */
    private array $factories = [];

    public function register(string $type, Closure $factory): void
    {
        $this->factories[$type] = $factory;
    }

    public function make(array $action): WorkflowAction
    {
        $type = $action['type'] ?? null;
        if (! is_string($type) || ! isset($this->factories[$type])) {
            throw new InvalidArgumentException("Unknown workflow action type: {$type}");
        }

        return ($this->factories[$type])($action);
    }

    public function types(): array
    {
        return array_keys($this->factories);
    }
}
