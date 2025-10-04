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
        Schema::create('layanan_ult', function (Blueprint $table) {
            $table->id();
            $table->foreignId('userid')->constrained('users')->onDelete('cascade');
            $table->foreignId('kategoripelaporid')->constrained('kategori_pelapor')->onDelete('cascade');
            $table->foreignId('klasifikasilayananid')->constrained('klasifikasi_layanan')->onDelete('cascade');
            $table->foreignId('jenislayananid')->constrained('jenis_layanan')->onDelete('cascade');
            $table->foreignId('timkerjaid')->constrained('tim_kerja')->onDelete('cascade');
            $table->foreignId('statuspengaduanid')->constrained('status_pengaduan')->nullable()->onDelete('cascade');
            $table->foreignId('statustindaklanjutid')->constrained('status_tindaklanjut')->nullable()->onDelete('cascade');
            $table->date('tanggal_masuk');
            $table->string('nama', 100);
            $table->string('nama_instansi', 100);
            $table->string('dokumen')->default('TIDAK');
            $table->text('signature_menyerahkan')->nullable();
            $table->text('signature_penerima')->nullable();
            $table->text('deskripsi_layanan')->nullable();
            $table->date('tanggal_pengaduan')->nullable();
            $table->date('tanggal_penyelesaian_pengaduan')->nullable();
            $table->text('deskripsi_pengaduan')->nullable();
            $table->text('deskripsi_penyelesaian_pengaduan')->nullable();
            $table->date('tanggal_tindaklanjut')->nullable();
            $table->text('deskripsi_tindaklanjut')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('layanan_ult');
    }
};
