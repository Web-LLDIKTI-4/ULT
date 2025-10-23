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
            $table->string('status_penerimaan_berkas')->nullable()->default('Belum Diterima')->after('signature_penerima');
            $table->dateTime('tanggal_diterima')->nullable()->after('status_penerimaan_berkas');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('layanan_ult', function (Blueprint $table) {
            $table->dropColumn(['status_penerimaan_berkas', 'tanggal_diterima']);
        });
    }
};
