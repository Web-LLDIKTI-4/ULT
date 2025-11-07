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
        Schema::table('penerimaan_berkas_non_ult', function (Blueprint $table) {
            $table->string('nama_berkas')->nullable()->after('tanggal_surat_masuk');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penerimaan_berkas_non_ult', function (Blueprint $table) {
            $table->dropColumn('nama_berkas');
        });
    }
};
