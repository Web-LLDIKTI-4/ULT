<?php

namespace Database\Seeders;

use App\Models\PermissionAccess;
use App\Models\Permissions;
use App\Models\Role;
use Illuminate\Database\Seeder;

/**
 * Beri semua role hak akses FAQ agar tombolnya tampil di topbar, hanya untuk membaca.
 * Role yang sudah punya rincian hak akses FAQ tidak diubah.
 * Jalankan sendiri: php artisan db:seed --class=FaqAccessSeeder
 */
class FaqAccessSeeder extends Seeder
{
    public function run(): void
    {
        $faq = Permissions::firstOrCreate(['permission_name' => 'Manajemen FAQ', 'group_name' => 'manage-faq']);

        foreach (Role::all() as $role) {
            $role->permissions()->syncWithoutDetaching([$faq->id]);
            PermissionAccess::firstOrCreate(
                ['roleid' => $role->id, 'permissionsid' => $faq->id],
                ['can_show' => true, 'can_create' => false, 'can_update' => false, 'can_delete' => false]
            );
        }
    }
}
