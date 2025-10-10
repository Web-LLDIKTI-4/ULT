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
        Schema::create('layanan_ult_tim_kerja', function (Blueprint $table) {
            $table->id();
            $table->foreignId('layananultid')->constrained('layanan_ult')->onDelete('cascade');
            $table->foreignId('timkerjaid')->constrained('tim_kerja')->onDelete('cascade');
            $table->timestamps();
            
            // Ensure unique combination
            $table->unique(['layananultid', 'timkerjaid'], 'layanan_ult_tim_kerja_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('layanan_ult_tim_kerja');
    }
};
