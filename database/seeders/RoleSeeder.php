<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Permissions;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all permissions by group name
        $permissions = [
            'manage-settings',
            'manage-users',
            'view-permissions',
            'manage-roles',
            'manage-klasifikasi-layanan',
            'manage-jenis-layanan',
            'manage-kategori-tamu',
            'manage-platform-pengaduan',
            'manage-status-tindaklanjut',
            'manage-status-pengaduan',
            'manage-tim-kerja',
            'manage-penanggung-jawab-kegiatan',
            'manage-panduan',
            'manage-pengaduan',
            'manage-pengajuan',
            'manage-ult',
            'manage-antrian',
            'manage-jadwal-kegiatan',
            'manage-buku-register-pelayanan-informasi-publik',
            'manage-rekapitulasi-audiensi',
            'manage-jadwal-kegiatan-pimpinan',
            'manage-kategori-informasi',
            'manage-penerimaan-berkas-ult',
            'manage-penerimaan-berkas-non-ult',
            'manage-nama-penerima-berkas',
            'manage-tujuan-penerima-berkas',
            'manage-history-hapus-layanan',
        ];

        $permissionIds = Permissions::whereIn('group_name', $permissions)->pluck('id')->toArray();

        // Create SUPERADMIN role
        $roleSuperadmin = Role::firstOrCreate(['jenis_role' => 'SUPERADMIN']);
        $roleSuperadmin->permissions()->syncWithoutDetaching($permissionIds);

        // Create permission_accesses for superadmin with full access (CRUD)
        foreach ($permissionIds as $permissionId) {
            \App\Models\PermissionAccess::updateOrCreate(
                [
                    'roleid' => $roleSuperadmin->id,
                    'permissionsid' => $permissionId,
                ],
                [
                    'can_create' => true,
                    'can_show' => true,
                    'can_update' => true,
                    'can_delete' => true,
                    'can_sign_pegawai' => true,
                ]
            );
        }
    }
}
