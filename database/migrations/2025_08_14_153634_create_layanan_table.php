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
        Schema::create('layanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('userid')->constrained('users')->onDelete('cascade');
            $table->foreignId('jenispelayananid')->constrained('jenis_pelayanan')->onDelete('cascade');
            $table->foreignId('kategoripelaporid')->constrained('kategori_pelapor')->onDelete('cascade');
            $table->foreignId('klasifikasilayananid')->constrained('klasifikasi_layanan')->onDelete('cascade');
            $table->foreignId('statuslayananid')->constrained('status_layanan')->onDelete('cascade');
            $table->foreignId('timkerjaid')->constrained('tim_kerja')->onDelete('cascade');
            $table->date('tanggal_masuk');
            $table->string('nama_pelapor', 50);
            $table->text('deskripsi_pengaduan');
            $table->string('bukti_tindak_lanjut', 50)->nullable();
            $table->string('tanggal_tindak_lanjut', 50)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('layanan');
    }
};
