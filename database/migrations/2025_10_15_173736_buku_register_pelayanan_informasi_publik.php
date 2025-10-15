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
        Schema::create('buku_register_pelayanan_informasi_publik', function (Blueprint $table) {
            $table->id();
            $table->foreignId('userid')->constrained('users')->onDelete('cascade');
            $table->string('nomor_register');
            $table->string('nama_pemohon');
            $table->string('alamat_pemohon');
            $table->string('kontak_pemohon');
            $table->string('informasi_yang_diminta');
            $table->string('tujuan_permintaan_informasi');
            $table->date('tanggal_permintaan_informasi');
            $table->date('tanggal_tanggapan_permohonan');
            $table->date('tanggal_penerimaan_keberatan')->nullable();
            $table->text('alasan_pengajuan_keberatan')->nullable();
            $table->date('tanggal_pemberian_dan_tanggapan')->nullable();
            $table->string('komisi_informasi')->nullable();
            $table->string('ptun_banding')->nullable();
            $table->string('ma_kasasi')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('buku_register_pelayanan_informasi_publik');
    }
};
