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
            $table->date('tanggal');
            $table->string('nama', 100);
            $table->text('deskripsi');
            $table->text('bukti_tindaklanjut')->nullable();
            $table->date('tanggal_tindaklanjut')->nullable();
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
