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
        Schema::create('log_pengguna', function (Blueprint $table) {
            $table->id();
            $table->foreignId('userid')->nullable()->constrained('users')->onDelete('cascade');
            $table->string('aktivitas');
            $table->string('ip_address')->nullable();
            $table->string('lokasi')->nullable();
            $table->text('user_agent')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_pengguna');
    }
};
