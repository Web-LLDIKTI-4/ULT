<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy extends PermissionPolicy
{
    protected string $permission = 'manage-users';

    /** Akun Superadmin hanya boleh diubah oleh Superadmin */
    public function update(User $user, ?User $target = null): bool
    {
        return parent::update($user) && (! $target?->isSuperadmin() || $user->isSuperadmin());
    }

    public function transfer(User $user, User $asal): bool
    {
        return $this->update($user, $asal);
    }

    /** Foto tampil di profil sendiri, menu Pengguna, dan Log Aktivitas Layanan (khusus Superadmin) */
    public function viewFoto(User $user, User $target): bool
    {
        return $user->is($target) || $this->view($user) || $user->isSuperadmin();
    }
}
