<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Lampiran FAQ tidak lagi khusus gambar. File lama tetap dipakai, namanya diambil dari lokasi filenya. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('faq', function (Blueprint $table) {
            $table->renameColumn('gambar', 'path_file');
        });
        Schema::table('faq', function (Blueprint $table) {
            $table->string('nama_file')->nullable()->after('jawaban');
        });
        DB::table('faq')->whereNotNull('path_file')->update(['nama_file' => DB::raw("SUBSTRING_INDEX(path_file, '/', -1)")]);
    }

    public function down(): void
    {
        Schema::table('faq', fn (Blueprint $table) => $table->dropColumn('nama_file'));
        Schema::table('faq', fn (Blueprint $table) => $table->renameColumn('path_file', 'gambar'));
    }
};
