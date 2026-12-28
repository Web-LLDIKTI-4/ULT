<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('layanan_ult', function (Blueprint $table) {
            $table->string('asal')->change(); // nama PT bisa sampai 255 karakter
            $table->string('jenis_asal', 20)->nullable()->after('nama');
            $table->string('kode_pt', 20)->nullable()->after('asal');
        });

        // Gabungan nama klasifikasi & standar pelayanan bisa melebihi 255 karakter
        Schema::table('history_hapus_layanan', function (Blueprint $table) {
            $table->text('klasifikasi_layanan')->change();
        });
    }

    // Lebar kolom sengaja tidak dikembalikan agar data panjang tidak terpotong
    public function down(): void
    {
        Schema::table('layanan_ult', function (Blueprint $table) {
            $table->dropColumn(['jenis_asal', 'kode_pt']);
        });
    }
};
