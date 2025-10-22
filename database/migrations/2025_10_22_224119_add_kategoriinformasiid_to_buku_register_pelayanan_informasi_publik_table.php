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
                // Gunakan nama constraint yang lebih pendek untuk menghindari error MySQL
                $table->foreign('kategoriinformasiid', 'fk_buku_register_kategori_info')
                    ->references('id')
                    ->on('kategori_informasi')
                    ->onDelete('set null');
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
                // Gunakan nama constraint yang sama seperti di up()
                $table->dropForeign('fk_buku_register_kategori_info');
                $table->dropColumn('kategoriinformasiid');
            }
        });
    }
};
