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
        'can_update_status_penerimaan_berkas',
        'can_sign_pegawai',
        'can_view_dashboard',
    ];

    protected $casts = [
        'can_create' => 'boolean',
        'can_show' => 'boolean',
        'can_delete' => 'boolean',
        'can_update' => 'boolean',
        'can_update_status_penerimaan_berkas' => 'boolean',
        'can_sign_pegawai' => 'boolean',
        'can_view_dashboard' => 'boolean',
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
