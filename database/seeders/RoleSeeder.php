<?php

namespace Database\Seeders;

use App\Models\PermissionAccess;
use App\Models\Permissions;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all permissions once
        $permissionIds = Permissions::pluck('id', 'group_name')->toArray();

        // Define role configurations
        $roleConfigs = [
            'SUPERADMIN' => [
                'can_sign_pegawai' => true,
                'full_access' => [
                    'manage-roles',
                    'manage-users',
                    'manage-settings',
                    'view-permissions',
                    'manage-klasifikasi-layanan',
                    'manage-jenis-layanan',
                    'manage-kategori-tamu',
                    'manage-platform-pengaduan',
                    'manage-status-tindaklanjut',
                    'manage-status-pengaduan',
                    'manage-tim-kerja',
                    'manage-penanggung-jawab-kegiatan',
                    'manage-panduan',
                    'manage-kategori-informasi',
                    'manage-nama-penerima-berkas',
                    'manage-tujuan-penerima-berkas',
                    'manage-history-hapus-layanan',
                    'manage-antrian',
                    'manage-faq',
                    'manage-standar-pelayanan',
                ],
                'read_only' => [
                    'manage-pengaduan',
                    'manage-ult',
                    'manage-penerimaan-berkas-ult',
                    'manage-penerimaan-berkas-non-ult',
                    'manage-jadwal-kegiatan',
                    'manage-jadwal-kegiatan-pimpinan',
                    'manage-buku-register-pelayanan-informasi-publik',
                    'manage-rekapitulasi-audiensi',
                ],
            ],
            'SEKRETARIS' => [
                'can_sign_pegawai' => false,
                'full_access' => [
                    'manage-rekapitulasi-audiensi',
                    'manage-jadwal-kegiatan-pimpinan',
                ],
                'read_only' => [],
            ],
            'OPERATOR LAYANAN INFORMASI' => [
                'can_sign_pegawai' => false,
                'full_access' => [
                    'manage-pengaduan',
                ],
            ],
            'OPERATOR ULT' => [
                'can_sign_pegawai' => false,
                'full_access' => [
                    'manage-ult',
                ],
            ],
            'KABAG' => [
                'can_sign_pegawai' => false,
                'read_only' => [
                    'manage-pengaduan',
                    'manage-ult',
                    'manage-penerimaan-berkas-ult',
                    'manage-penerimaan-berkas-non-ult',
                    'manage-jadwal-kegiatan',
                    'manage-jadwal-kegiatan-pimpinan',
                    'manage-buku-register-pelayanan-informasi-publik',
                ],
            ],
            'PENGUSUL' => ['can_sign_pegawai' => false],
            'ADMIN PENGADUAN DAN ULT' => [
                'can_sign_pegawai' => true,
                'full_access' => [
                    'manage-pengaduan',
                    'manage-ult',
                    'manage-buku-register-pelayanan-informasi-publik',
                ],
                'read_only' => [
                    'manage-penerimaan-berkas-ult',
                    'manage-penerimaan-berkas-non-ult',
                ],
            ],
            'OPERATOR REGISTER PP' => [
                'can_sign_pegawai' => false,
                'full_access' => [
                    'manage-buku-register-pelayanan-informasi-publik',
                ],
            ],
            'OPERATOR PERSURATAN ULT' => [
                'can_sign_pegawai' => true,
                'full_access' => [
                    'manage-penerimaan-berkas-ult',
                ],
            ],
            'OPERATOR PERSURATAN NON ULT' => [
                'can_sign_pegawai' => false,
                'full_access' => [
                    'manage-penerimaan-berkas-non-ult',
                ],
            ],
            'OPERATOR KEGIATAN' => [
                'can_sign_pegawai' => false,
                'full_access' => [
                    'manage-jadwal-kegiatan',
                ],
            ],
        ];

        foreach ($roleConfigs as $roleName => $config) {
            $role = Role::firstOrCreate(['jenis_role' => $roleName]);

            // Attach permissions if defined
            $fullAccess = $config['full_access'] ?? [];
            $readOnly = $config['read_only'] ?? [];
            $allRolePermissions = array_merge($fullAccess, $readOnly);

            if (! empty($allRolePermissions)) {
                $rolePermissionIds = array_intersect_key($permissionIds, array_flip($allRolePermissions));
                $role->permissions()->syncWithoutDetaching(array_values($rolePermissionIds));

                // Create permission access records
                foreach ($rolePermissionIds as $permName => $permId) {
                    $isFullAccess = in_array($permName, $fullAccess);

                    $access = PermissionAccess::updateOrCreate(
                        [
                            'roleid' => $role->id,
                            'permissionsid' => $permId,
                        ],
                        [
                            'can_create' => $isFullAccess,
                            'can_show' => true,
                            'can_update' => $isFullAccess,
                            'can_delete' => $isFullAccess,
                            'can_sign_pegawai' => $config['can_sign_pegawai'],
                        ]
                    );

                    // Hanya untuk data baru, agar pilihan admin tidak tertimpa saat seeder dijalankan ulang
                    if ($access->wasRecentlyCreated) {
                        $access->update(['can_view_dashboard' => in_array($permName, Permissions::DASHBOARD, true)]);
                    }
                }
            }
        }
    }
}
