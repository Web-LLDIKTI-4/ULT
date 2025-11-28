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
        Schema::table('jadwal_kegiatan', function (Blueprint $table) {
            $table->text('keterangan')->nullable()->change();
        });

        Schema::table('jadwal_kegiatan_pimpinan', function (Blueprint $table) {
            $table->renameColumn('tanggal', 'tanggal_mulai_acara');
            $table->dateTime('tanggal_selesai_acara')->nullable()->after('tanggal_mulai_acara');
            $table->renameColumn('lokasi', 'tempat_kegiatan');
            $table->text('tempat_kegiatan')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jadwal_kegiatan', function (Blueprint $table) {
            $table->text('keterangan')->nullable()->change();
        });

        Schema::table('jadwal_kegiatan_pimpinan', function (Blueprint $table) {
            $table->renameColumn('tanggal_mulai_acara', 'tanggal');
            $table->dropColumn('tanggal_selesai_acara');
            $table->renameColumn('tempat_kegiatan', 'lokasi');
            $table->string('lokasi')->change();
        });
    }
};
