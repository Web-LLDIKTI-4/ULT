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
            $table->renameColumn('alamat_pemohon', 'asal_pemohon');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('buku_register_pelayanan_informasi_publik', function (Blueprint $table) {
            $table->renameColumn('asal_pemohon', 'alamat_pemohon');
        });
    }
};
