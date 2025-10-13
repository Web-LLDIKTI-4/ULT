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
        // Remove deskripsi_penyelesaian_pengaduan from pengaduan table if exists
        if (Schema::hasColumn('pengaduan', 'deskripsi_penyelesaian_pengaduan')) {
            Schema::table('pengaduan', function (Blueprint $table) {
                $table->dropColumn('deskripsi_penyelesaian_pengaduan');
            });
        }

        // Remove deskripsi_penyelesaian_pengaduan and tanggal_tindaklanjut from layanan_ult table if exist
        Schema::table('layanan_ult', function (Blueprint $table) {
            $dropCols = [];
            if (Schema::hasColumn('layanan_ult', 'deskripsi_penyelesaian_pengaduan')) {
                $dropCols[] = 'deskripsi_penyelesaian_pengaduan';
            }
            if (Schema::hasColumn('layanan_ult', 'tanggal_tindaklanjut')) {
                $dropCols[] = 'tanggal_tindaklanjut';
            }
            if (count($dropCols)) {
                $table->dropColumn($dropCols);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Add back deskripsi_penyelesaian_pengaduan to pengaduan table
        Schema::table('pengaduan', function (Blueprint $table) {
            $table->text('deskripsi_penyelesaian_pengaduan')->nullable();
        });

        // Add back deskripsi_penyelesaian_pengaduan to layanan_ult table
        Schema::table('layanan_ult', function (Blueprint $table) {
            $table->text('deskripsi_penyelesaian_pengaduan')->nullable();
            $table->date('tanggal_tindaklanjut')->nullable()->after('tanggal_penyelesaian_pengaduan');
        });
    }
};
