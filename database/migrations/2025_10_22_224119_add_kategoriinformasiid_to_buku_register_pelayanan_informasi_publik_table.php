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
            if (!Schema::hasColumn('buku_register_pelayanan_informasi_publik', 'kategoriinformasiid')) {
                $table->unsignedBigInteger('kategoriinformasiid')->nullable()->after('userid');
                $table->foreign('kategoriinformasiid')->references('id')->on('kategori_informasi')->onDelete('set null');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('buku_register_pelayanan_informasi_publik', function (Blueprint $table) {
            if (Schema::hasColumn('buku_register_pelayanan_informasi_publik', 'kategoriinformasiid')) {
                $table->dropForeign(['kategoriinformasiid']);
                $table->dropColumn('kategoriinformasiid');
            }
        });
    }
};
