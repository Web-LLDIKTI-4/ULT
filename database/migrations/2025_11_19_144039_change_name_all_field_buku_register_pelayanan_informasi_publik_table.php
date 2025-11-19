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
        Schema::table('buku_register_pelayanan_informasi_publik', function (Blueprint $table) {
            $table->addColumn('string', 'waktu_penyelesaian_permintaan_informasi')->after('waktu_dan_tanggapan_permohonan');
            $table->renameColumn('tanggal_permintaan_informasi', 'waktu_permintaan_informasi');
            $table->renameColumn('tanggal_tanggapan_permohonan', 'waktu_dan_tanggapan_permohonan');
            $table->renameColumn('tanggal_penerimaan_keberatan', 'waktu_penerimaan_keberatan');
            $table->renameColumn('tanggal_pemberian_dan_tanggapan', 'waktu_pemberian_dan_tanggapan_dan_keberatan');
            $table->addColumn('string', 'waktu_penyelesaian_permintaan_informasi')->after('waktu_pemberian_dan_tanggapan_dan_keberatan');
            $table->addColumn('string', 'status_permohonan')->after('userid');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('buku_register_pelayanan_informasi_publik', function (Blueprint $table) {
            $table->dropColumn('waktu_penyelesaian_permintaan_informasi');
            $table->renameColumn('waktu_permintaan_informasi', 'tanggal_permintaan_informasi');
            $table->renameColumn('waktu_dan_tanggapan_permohonan', 'tanggal_tanggapan_permohonan');
            $table->renameColumn('waktu_penerimaan_keberatan', 'tanggal_penerimaan_keberatan');
            $table->renameColumn('waktu_pemberian_dan_tanggapan_dan_keberatan', 'tanggal_pemberian_dan_tanggapan');
            $table->dropColumn('waktu_penyelesaian_permintaan_informasi');
            $table->dropColumn('status_permohonan');
        });
    }
};
