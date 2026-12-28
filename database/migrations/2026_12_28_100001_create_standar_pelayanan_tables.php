<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('standar_pelayanan', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->string('nama_file')->nullable(); // nama asli untuk tampilan
            $table->string('path_file')->nullable();
            $table->timestamps();
        });

        Schema::create('layanan_ult_standar_pelayanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('layananultid')->constrained('layanan_ult')->onDelete('cascade');
            $table->foreignId('standarpelayananid')->constrained('standar_pelayanan')->restrictOnDelete();
            $table->timestamps();

            $table->unique(['layananultid', 'standarpelayananid'], 'layanan_ult_standar_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('layanan_ult_standar_pelayanan');
        Schema::dropIfExists('standar_pelayanan');
    }
};
