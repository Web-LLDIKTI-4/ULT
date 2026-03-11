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
        Schema::create('kontak_pimpinan_pt', function (Blueprint $table) {
            $table->id();
            $table->foreignId('perguruantinggiid')->constrained('perguruan_tinggi')->onDelete('cascade');
            $table->string('nama_pimpinan')->nullable();
            $table->string('kontak')->nullable();
            $table->string('kontak_humas_pic')->nullable();
            $table->string('sudah_di_group')->default('Belum');
            $table->date('status_update')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kontak_pimpinan_pt');
    }
};
