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

    /** Menu yang punya tampilan di dashboard */
    public const DASHBOARD = [
        'manage-ult',
        'manage-pengaduan',
        'manage-rekapitulasi-audiensi',
        'manage-buku-register-pelayanan-informasi-publik',
        'manage-penerimaan-berkas-ult',
        'manage-penerimaan-berkas-non-ult',
        'manage-jadwal-kegiatan',
    ];

    public function punyaDashboard(): bool
    {
        return in_array($this->group_name, self::DASHBOARD, true);
    }

    public function roles() {
        return $this->belongsToMany(Role::class, 'role_permissions');
    }
}
