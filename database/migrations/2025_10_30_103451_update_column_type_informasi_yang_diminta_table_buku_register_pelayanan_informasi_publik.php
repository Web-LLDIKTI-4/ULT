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
        Schema::table('buku_register_pelayanan_informasi_publik', function (Blueprint $table) {
            $table->text('informasi_yang_diminta')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('buku_register_pelayanan_informasi_publik', function (Blueprint $table) {
            $table->string('informasi_yang_diminta', 255)->change();
        });
    }
};
