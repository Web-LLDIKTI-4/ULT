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
        Schema::create('layanan_ult_file_penyelesaian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('layananultid')->constrained('layanan_ult')->onDelete('cascade');
            $table->string('nama_file');
            $table->string('path_file');
            $table->string('ukuran_file')->nullable();
            $table->string('tipe_file')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('layanan_ult_file_penyelesaian');
    }
};
