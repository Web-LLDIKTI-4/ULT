<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermissionAccess extends Model
{
    protected $table = 'permission_accesses';

    protected $fillable = [
        'roleid',
        'permissionsid',
        'can_create',
        'can_show',
        'can_delete',
        'can_update',
    ];

    protected $casts = [
        'can_create' => 'boolean',
        'can_show' => 'boolean',
        'can_delete' => 'boolean',
        'can_update' => 'boolean',
    ];

    public function permission()
    {
        return $this->belongsTo(Permissions::class, 'permissionsid');
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'roleid');
    }
}
