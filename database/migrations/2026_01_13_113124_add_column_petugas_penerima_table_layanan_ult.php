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
            $table->unsignedBigInteger('petugas_penerima')->nullable()->after('dokumen');
            $table->foreign('petugas_penerima')->references('id')->on('tujuan_penerima_berkas')->onDelete('set null');

            $table->string('signature_otomatis')->default('TIDAK')->after('nama_penerima_berkas');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('layanan_ult', function (Blueprint $table) {
            $table->dropForeign(['petugas_penerima']);
            $table->dropColumn('petugas_penerima');
            $table->dropColumn('signature_otomatis');
        });
    }
};
