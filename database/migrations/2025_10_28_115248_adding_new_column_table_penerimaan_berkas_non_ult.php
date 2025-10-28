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
            $table->string('nama_penerima')->nullable()->after('tujuan');
            $table->datetime('tanggal_surat_masuk')->nullable()->after('nama_penerima');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penerimaan_berkas_non_ult', function (Blueprint $table) {
            $table->dropColumn('nama_penerima');
            $table->dropColumn('tanggal_surat_masuk');
        });
    }
};
