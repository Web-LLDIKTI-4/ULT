<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('permission_accesses', function (Blueprint $table) {
            $table->boolean('can_sign_pegawai')->default(false)->after('can_update_status_penerimaan_berkas');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('permission_accesses', function (Blueprint $table) {
            $table->dropColumn('can_sign_pegawai');
        });
    }
};
