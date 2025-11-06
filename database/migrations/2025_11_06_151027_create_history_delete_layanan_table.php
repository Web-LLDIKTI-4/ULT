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
        Schema::create('history_hapus_layanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('userid')->constrained('users')->onDelete('cascade');
            $table->string('layanan');
            $table->string('platform_layanan')->nullable();
            $table->string('kategori_tamu_pelapor');
            $table->string('jenis_layanan');
            $table->string('klasifikasi_layanan');
            $table->string('tim_kerja');
            $table->string('nama');
            $table->string('asal');
            $table->string('nomor_agenda')->nullable();
            $table->datetime('tanggal_layanan');
            $table->text('alasan_hapus');
            $table->datetime('tanggal_hapus');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('history_hapus_layanan');
    }
};
