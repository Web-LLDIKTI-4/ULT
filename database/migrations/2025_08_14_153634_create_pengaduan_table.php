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
        Schema::create('pengaduan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('userid')->constrained('users')->onDelete('cascade');
            $table->foreignId('platformid')->constrained('platform_pengaduan')->onDelete('cascade');
            $table->foreignId('kategoripelaporid')->constrained('kategori_pelapor')->onDelete('cascade');
            $table->foreignId('klasifikasilayananid')->constrained('klasifikasi_layanan')->onDelete('cascade');
            $table->foreignId('statuspengaduanid')->constrained('status_pengaduan')->onDelete('cascade');
            $table->foreignId('statustindaklanjutid')->constrained('status_tindaklanjut')->onDelete('cascade');
            $table->foreignId('timkerjaid')->constrained('tim_kerja')->onDelete('cascade');
            $table->date('tanggal_pengaduan');
            $table->string('identitas_pelapor', 100);
            $table->string('nama_instansi', 100);
            $table->string('nomor_agenda', 100)->nullable();
            $table->date('tanggal_penyelesaian_pengaduan')->nullable();
            $table->date('tanggal_tindaklanjut')->nullable();
            $table->string('bukti_dokumen_tindaklanjut')->default('TIDAK');
            $table->text('deskripsi_tindaklanjut')->nullable();
            $table->text('deskripsi_pengaduan');
            $table->text('deskripsi_penyelesaian_pengaduan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaduan');
    }
};
