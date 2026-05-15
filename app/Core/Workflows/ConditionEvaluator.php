<?php

namespace App\Core\Workflows;

use Illuminate\Support\Arr;

/**
 * Evaluates simple AND-joined condition arrays against a context payload.
 *
 * Each condition is `[path, operator, value]`. `path` uses dot-notation against the
 * context (`payload.priority`), `operator` is one of `=`, `!=`, `>`, `>=`, `<`, `<=`,
 * `in`, `not_in`, `contains`, `exists`. An empty/missing list matches everything.
 */
class ConditionEvaluator
{
    /**
     * @param  list<array<int,mixed>>  $conditions
     * @param  array<string,mixed>  $context
     */
    public function matches(array $conditions, array $context): bool
    {
        foreach ($conditions as $condition) {
            if (! $this->check($condition, $context)) {
                return false;
            }
        }

        return true;
    }

    /**
     * @param  array<int,mixed>  $condition
     * @param  array<string,mixed>  $context
     */
    private function check(array $condition, array $context): bool
    {
        [$path, $op, $expected] = array_pad($condition, 3, null);
        if (! is_string($path) || $path === '') {
            return false;
        }

        $actual = Arr::get($context, $path);

        return match ($op) {
            '=', '==' => $actual == $expected,
            '!=' => $actual != $expected,
            '>' => is_numeric($actual) && $actual > $expected,
            '>=' => is_numeric($actual) && $actual >= $expected,
            '<' => is_numeric($actual) && $actual < $expected,
            '<=' => is_numeric($actual) && $actual <= $expected,
            'in' => is_array($expected) && in_array($actual, $expected, false),
            'not_in' => is_array($expected) && ! in_array($actual, $expected, false),
            'contains' => is_string($actual) && is_string($expected) && str_contains($actual, $expected),
            'exists' => $actual !== null,
            default => false,
        };
    }
}
