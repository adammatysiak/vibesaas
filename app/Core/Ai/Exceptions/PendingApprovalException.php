<?php

namespace App\Core\Ai\Exceptions;

use RuntimeException;

class PendingApprovalException extends RuntimeException
{
    public function __construct(public readonly int $approvalId, string $message = 'Agent run staged for operator approval.')
    {
        parent::__construct($message);
    }
}
