<?php

namespace App\Models;

use App\Models\Role;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permissions extends Model
{
    /** @use HasFactory<\Database\Factories\PermissionsFactory> */
    use HasFactory;
    protected $table = 'permissions';
    protected $fillable = [
        'permission_name',
        'group_name'
    ];

    public function roles() {
        return $this->belongsToMany(Role::class, 'role_permissions');
    }
}
