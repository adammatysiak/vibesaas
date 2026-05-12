<?php

namespace App\Modules\Automations\Policies;

use App\Models\User;
use App\Modules\Automations\Models\AutomationWorkflow;

class AutomationWorkflowPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('automations.view') || $user->can('automations.manage');
    }

    public function view(User $user, AutomationWorkflow $workflow): bool
    {
        return $this->viewAny($user)
            && ($workflow->tenant_id === null || $workflow->tenant_id === $user->tenant_id);
    }

    public function create(User $user): bool
    {
        return $user->can('automations.manage');
    }

    public function update(User $user, AutomationWorkflow $workflow): bool
    {
        return $this->create($user)
            && ($workflow->tenant_id === null || $workflow->tenant_id === $user->tenant_id);
    }

    public function delete(User $user, AutomationWorkflow $workflow): bool
    {
        return $this->update($user, $workflow);
    }
}
