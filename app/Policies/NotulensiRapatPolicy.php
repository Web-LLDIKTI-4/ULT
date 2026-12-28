<?php

namespace App\Policies;

use App\Models\NotulensiRapat;
use App\Models\User;

/** Hak akses per role, ditambah batasan: hanya pemilik notulensi atau Superadmin. */
class NotulensiRapatPolicy extends PermissionPolicy
{
    protected string $permission = 'manage-notulensi-rapat';

    public function view(User $user, ?NotulensiRapat $notulensi = null): bool
    {
        return parent::view($user) && $this->owns($user, $notulensi);
    }

    public function update(User $user, ?NotulensiRapat $notulensi = null): bool
    {
        return parent::update($user) && $this->owns($user, $notulensi);
    }

    public function delete(User $user, ?NotulensiRapat $notulensi = null): bool
    {
        return parent::delete($user) && $this->owns($user, $notulensi);
    }

    private function owns(User $user, ?NotulensiRapat $notulensi): bool
    {
        return $user->isSuperadmin() || $notulensi?->user_id === $user->id;
    }
}
