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
        return $this->viewAny($user) && $this->sameTenant($user, $definition->getAttribute('tenant_id'));
    }

    public function create(User $user): bool
    {
        return $user->can('customfields.manage');
    }

    public function update(User $user, CustomFieldDefinition $definition): bool
    {
        return $this->create($user) && $this->sameTenant($user, $definition->getAttribute('tenant_id'));
    }

    public function delete(User $user, CustomFieldDefinition $definition): bool
    {
        return $this->update($user, $definition);
    }

    private function sameTenant(User $user, mixed $recordTenantId): bool
    {
        $userTenantId = $user->tenant_id;

        if (! is_string($recordTenantId) || $recordTenantId === '' || ! is_string($userTenantId) || $userTenantId === '') {
            return false;
        }

        return $recordTenantId === $userTenantId;
    }
}
