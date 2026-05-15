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
    /** @var array<string, Closure(array<string,mixed>):WorkflowAction> */
    private array $factories = [];

    /**
     * @param  Closure(array<string,mixed>):WorkflowAction  $factory
     */
    public function register(string $type, Closure $factory): void
    {
        $this->factories[$type] = $factory;
    }

    /**
     * @param  array<string,mixed>  $action
     */
    public function make(array $action): WorkflowAction
    {
        $type = $action['type'] ?? null;
        if (! is_string($type) || ! isset($this->factories[$type])) {
            throw new InvalidArgumentException('Unknown workflow action type: '.(is_scalar($type) ? (string) $type : get_debug_type($type)));
        }

        return ($this->factories[$type])($action);
    }

    /**
     * @return list<string>
     */
    public function types(): array
    {
        return array_keys($this->factories);
    }
}
