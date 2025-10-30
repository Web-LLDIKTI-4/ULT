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
        Schema::table('layanan_ult', function (Blueprint $table) {
            $table->text('tanda_tangan_pegawai')->nullable()->after('tanggal_diterima');
            $table->datetime('tanggal_diterima_pegawai')->nullable()->after('tanda_tangan_pegawai');
        });
        Schema::table('penerimaan_berkas_non_ult', function (Blueprint $table) {
            $table->text('tanda_tangan_pegawai')->nullable()->after('tanggal_diterima');
            $table->datetime('tanggal_diterima_pegawai')->nullable()->after('tanda_tangan_pegawai');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('layanan_ult', function (Blueprint $table) {
            $table->dropColumn('tanda_tangan_pegawai');
            $table->dropColumn('tanggal_diterima_pegawai');
        });
        Schema::table('penerimaan_berkas_non_ult', function (Blueprint $table) {
            $table->dropColumn('tanda_tangan_pegawai');
            $table->dropColumn('tanggal_diterima_pegawai');
        });
    }
};
