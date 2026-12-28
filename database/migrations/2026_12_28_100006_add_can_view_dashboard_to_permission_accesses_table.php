<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menu yang punya grafik di dashboard saat migration ini dibuat */
    private const DASHBOARD = [
        'manage-ult',
        'manage-pengaduan',
        'manage-rekapitulasi-audiensi',
        'manage-buku-register-pelayanan-informasi-publik',
        'manage-penerimaan-berkas-ult',
        'manage-penerimaan-berkas-non-ult',
        'manage-jadwal-kegiatan',
    ];

    public function up(): void
    {
        Schema::table('permission_accesses', function (Blueprint $table) {
            $table->boolean('can_view_dashboard')->default(false)->after('can_sign_pegawai');
        });

        // Role yang sudah ada tetap melihat grafiknya, sampai diubah lewat menu Role
        $hakRole = DB::table('role_permissions')
            ->join('permissions', 'permissions.id', '=', 'role_permissions.permissionid')
            ->whereIn('permissions.group_name', self::DASHBOARD)
            ->get(['role_permissions.roleid', 'role_permissions.permissionid']);

        foreach ($hakRole as $hak) {
            DB::table('permission_accesses')->updateOrInsert(
                ['roleid' => $hak->roleid, 'permissionsid' => $hak->permissionid],
                ['can_view_dashboard' => true]
            );
        }
    }

    public function down(): void
    {
        Schema::table('permission_accesses', fn (Blueprint $table) => $table->dropColumn('can_view_dashboard'));
    }
};
