<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jadwal_kegiatan_pimpinan', function (Blueprint $table) {
            $table->text('keterangan')->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('jadwal_kegiatan_pimpinan')->whereNull('keterangan')->update(['keterangan' => '']);

        Schema::table('jadwal_kegiatan_pimpinan', function (Blueprint $table) {
            $table->text('keterangan')->nullable(false)->change();
        });
    }
};
