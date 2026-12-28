<?php

namespace App\Policies;

use App\Models\User;

/** Policy berbasis hak akses per role (tabel permission_accesses). */
abstract class PermissionPolicy
{
    protected string $permission;

    public function viewAny(User $user): bool
    {
        return $user->hasPermission($this->permission);
    }

    public function view(User $user): bool
    {
        return $this->can($user, 'can_show');
    }

    public function create(User $user): bool
    {
        return $this->can($user, 'can_create');
    }

    public function update(User $user): bool
    {
        return $this->can($user, 'can_update');
    }

    public function delete(User $user): bool
    {
        return $this->can($user, 'can_delete');
    }

    protected function can(User $user, string $action): bool
    {
        $access = $user->getPermissionAccess($this->permission);

        return $access->has_permission && $access->{$action};
    }
}
