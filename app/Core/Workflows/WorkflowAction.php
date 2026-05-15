<?php

namespace App\Core\Workflows;

interface WorkflowAction
{
    /**
     * @param  array<string,mixed>  $context
     */
    public function handle(array $context = []): mixed;
}
