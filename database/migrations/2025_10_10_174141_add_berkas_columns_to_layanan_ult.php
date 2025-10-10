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
            // Add columns for berkas functionality
            $table->string('nama_berkas')->nullable()->after('dokumen');
            $table->integer('jumlah_berkas')->nullable()->after('nama_berkas');
            $table->enum('kelengkapan', ['Lengkap', 'Tidak Lengkap'])->nullable()->after('jumlah_berkas');
            $table->text('kekurangan')->nullable()->after('kelengkapan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('layanan_ult', function (Blueprint $table) {
            $table->dropColumn(['nama_berkas', 'jumlah_berkas', 'kelengkapan', 'kekurangan']);
        });
    }
};
