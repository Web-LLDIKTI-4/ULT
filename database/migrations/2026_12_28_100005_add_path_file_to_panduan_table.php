<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Lokasi file dipisah dari nama aslinya agar panduan bernama sama tidak saling menimpa. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('panduan', function (Blueprint $table) {
            $table->string('path_file')->nullable()->after('nama_file');
        });
        DB::table('panduan')->whereNotNull('nama_file')->update(['path_file' => DB::raw("CONCAT('dokumen-panduan/', nama_file)")]);
    }

    public function down(): void
    {
        Schema::table('panduan', fn (Blueprint $table) => $table->dropColumn('path_file'));
    }
};
