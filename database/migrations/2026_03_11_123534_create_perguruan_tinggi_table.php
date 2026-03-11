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
        Schema::create('perguruan_tinggi', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pt', 20)->nullable();
            $table->string('nama_pt');
            $table->string('apt')->nullable();
            $table->text('alamat_pt')->nullable();
            $table->string('jenis_pt', 50);
            $table->integer('jumlah_program_studi')->default(0);
            $table->string('domisili');
            $table->string('provinsi', 100);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perguruan_tinggi');
    }
};
