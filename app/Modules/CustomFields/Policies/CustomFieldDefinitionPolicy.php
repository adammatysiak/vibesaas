<?php

namespace App\Modules\CustomFields\Policies;

use App\Models\User;
use App\Modules\CustomFields\Models\CustomFieldDefinition;

class CustomFieldDefinitionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('customfields.view') || $user->can('customfields.manage');
    }

    public function view(User $user, CustomFieldDefinition $definition): bool
    {
        return $this->viewAny($user) && (string) $definition->getAttribute('tenant_id') === (string) $user->tenant_id;
    }

    public function create(User $user): bool
    {
        return $user->can('customfields.manage');
    }

    public function update(User $user, CustomFieldDefinition $definition): bool
    {
        return $this->create($user) && (string) $definition->getAttribute('tenant_id') === (string) $user->tenant_id;
    }

    public function delete(User $user, CustomFieldDefinition $definition): bool
    {
        return $this->update($user, $definition);
    }
}
