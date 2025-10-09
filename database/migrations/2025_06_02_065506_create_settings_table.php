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
        Schema::create('settings', function (Blueprint $table) {
            $table->string('settingsid', 12)->primary();
            $table->string('app_name', 50);
            $table->string('instansi', 100);
            $table->string('theme_color', 50);
            $table->string('favicon', 50)->nullable();
            $table->string('logo', 50)->nullable();
            $table->string('background_image', 50)->nullable();
            $table->string('link_tiktok')->nullable();
            $table->string('link_x')->nullable();
            $table->string('link_instagram')->nullable();
            $table->string('link_facebook')->nullable();
            $table->string('link_youtube')->nullable();
            $table->string('cap_stempel', 50)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
