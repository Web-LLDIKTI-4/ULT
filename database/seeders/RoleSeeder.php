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
        // Define permissions
        $allPermissions = [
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

        $superadminPermissionIds = Permissions::whereIn('group_name', $allPermissions)->pluck('id', 'group_name')->toArray();

        // Only manage-ult and manage-antrian for ANTRIAN role
        $antrianPermissions = ['manage-ult', 'manage-antrian'];
        $antrianPermissionIds = Permissions::whereIn('group_name', $antrianPermissions)->pluck('id', 'group_name')->toArray();

        // Roles to create
        $roles = [
            ['jenis_role' => 'SUPERADMIN', 'can_sign_pegawai' => true],
            ['jenis_role' => 'KABAG', 'can_sign_pegawai' => false],
            ['jenis_role' => 'OPERATOR LAYANAN INFORMASI', 'can_sign_pegawai' => true],
            ['jenis_role' => 'OPERATOR ULT', 'can_sign_pegawai' => true],
        ];

        foreach ($roles as $roleData) {
            $role = Role::firstOrCreate(['jenis_role' => $roleData['jenis_role']]);

            if ($roleData['jenis_role'] === 'SUPERADMIN') {
            $role->permissions()->syncWithoutDetaching(array_values($superadminPermissionIds));
            foreach ($superadminPermissionIds as $permissionId) {
                \App\Models\PermissionAccess::updateOrCreate(
                [
                    'roleid' => $role->id,
                    'permissionsid' => $permissionId,
                ],
                [
                    'can_create' => true,
                    'can_show' => true,
                    'can_update' => true,
                    'can_delete' => true,
                    'can_sign_pegawai' => $roleData['can_sign_pegawai'],
                ]
                );
            }
            } elseif ($roleData['jenis_role'] === 'OPERATOR ULT') {
            $role->permissions()->syncWithoutDetaching(array_values($antrianPermissionIds));
                foreach ($antrianPermissionIds as $groupName => $permissionId) {
                    // Only read for manage-antrian, full for manage-ult
                    if ($groupName === 'manage-antrian') {
                    \App\Models\PermissionAccess::updateOrCreate(
                        [
                        'roleid' => $role->id,
                        'permissionsid' => $permissionId,
                        ],
                        [
                        'can_create' => false,
                        'can_show' => true,
                        'can_update' => false,
                        'can_delete' => false,
                        'can_sign_pegawai' => $roleData['can_sign_pegawai'],
                        ]
                    );
                } else {
                    \App\Models\PermissionAccess::updateOrCreate(
                        [
                        'roleid' => $role->id,
                        'permissionsid' => $permissionId,
                        ],
                        [
                        'can_create' => true,
                        'can_show' => true,
                        'can_update' => true,
                        'can_delete' => true,
                        'can_sign_pegawai' => $roleData['can_sign_pegawai'],
                        ]
                    );
                }
            }
            }
        }
    }
}
