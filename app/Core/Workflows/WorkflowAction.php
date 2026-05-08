<?php

namespace App\Core\Workflows;

interface WorkflowAction
{
    public function handle(array $context = []): mixed;
}
