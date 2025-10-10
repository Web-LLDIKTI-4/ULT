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
            // Rename tanggal_masuk to tanggal
            $table->renameColumn('tanggal_masuk', 'tanggal');
            
            // Rename nama_instansi to asal
            $table->renameColumn('nama_instansi', 'asal');
            
            // Drop columns that are no longer needed
            $table->dropColumn(['tanggal_pengaduan', 'tanggal_tindaklanjut']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('layanan_ult', function (Blueprint $table) {
            // Reverse the column renames
            $table->renameColumn('tanggal', 'tanggal_masuk');
            $table->renameColumn('asal', 'nama_instansi');
            
            // Add back the dropped columns
            $table->date('tanggal_pengaduan')->nullable()->after('deskripsi_layanan');
            $table->date('tanggal_tindaklanjut')->nullable()->after('deskripsi_penyelesaian_pengaduan');
        });
    }
};
