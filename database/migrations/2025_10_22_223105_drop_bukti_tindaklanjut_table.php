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
        Schema::dropIfExists('bukti_tindaklanjut');
        Schema::table('pengaduan', function (Blueprint $table) {
            $table->dropColumn('bukti_dokumen_tindaklanjut');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('bukti_tindaklanjut', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengaduanid')->constrained('pengaduan')->onDelete('cascade');
            $table->string('nama_file');
            $table->timestamps();

            $table->foreign('pengaduanid')->references('id')->on('pengaduan')->onDelete('cascade');
        });
        Schema::table('pengaduan', function (Blueprint $table) {
            $table->string('bukti_dokumen_tindaklanjut')->nullable()->after('tanggal_tindaklanjut');
        });
    }
};
