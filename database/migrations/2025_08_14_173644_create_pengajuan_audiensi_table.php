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
        Schema::create('pengajuan_audiensi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('userid')->constrained('users')->onDelete('cascade');
            $table->date('tanggal_pertemuan');
            $table->time('waktu_pertemuan_start');
            $table->time('waktu_pertemuan_end');
            $table->string('perihal', 100);
            $table->text('deskripsi');
            $table->text('catatan')->nullable();
            $table->string('status', 20)->default('pending'); // Added status field
            $table->string('tempat_pertemuan', 100);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuan_audiensi');
    }
};
