<?php

namespace App\Models;

use App\Models\User;
use App\Models\Permissions;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    protected $table = 'role';
    protected $fillable = [
        'jenis_role'
    ];

    public function user() {
        return $this->hasMany(User::class);
    }

    public function permissions() {
        return $this->belongsToMany(Permissions::class, 'role_permissions', 'roleid', 'permissionid');
    }

    // Get permission accesses for permissions assigned to this role
    public function permissionAccesses() {
        $permissionIds = $this->permissions()->pluck('permissions.id')->toArray();
        return PermissionAccess::whereIn('permissionsid', $permissionIds);
    }
}
