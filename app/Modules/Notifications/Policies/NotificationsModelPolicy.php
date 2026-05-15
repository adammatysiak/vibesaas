<?php

namespace App\Modules\Notifications\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class NotificationsModelPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('notifications.view') || $user->can('notifications.manage');
    }

    public function view(User $user, Model $record): bool
    {
        return $this->viewAny($user) && $this->sameTenant($user, $record->getAttribute('tenant_id'));
    }

    public function create(User $user): bool
    {
        return $user->can('notifications.manage');
    }

    public function update(User $user, Model $record): bool
    {
        return $this->create($user) && $this->sameTenant($user, $record->getAttribute('tenant_id'));
    }

    public function delete(User $user, Model $record): bool
    {
        return $this->update($user, $record);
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
