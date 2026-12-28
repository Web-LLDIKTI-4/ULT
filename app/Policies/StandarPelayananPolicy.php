<?php

namespace App\Policies;

class StandarPelayananPolicy extends PermissionPolicy
{
    protected string $permission = 'manage-standar-pelayanan';
}
