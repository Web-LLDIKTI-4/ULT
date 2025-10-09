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
        // Only rename table if kategori_pelapor exists and kategori_tamu doesn't exist
        if (Schema::hasTable('kategori_pelapor') && !Schema::hasTable('kategori_tamu')) {
            Schema::rename('kategori_pelapor', 'kategori_tamu');
        }
        
        // Update column name in layanan_ult table if the old column exists
        if (Schema::hasTable('layanan_ult') && Schema::hasColumn('layanan_ult', 'kategoripelaporid')) {
            Schema::table('layanan_ult', function (Blueprint $table) {
                $table->renameColumn('kategoripelaporid', 'kategoritamuid');
            });
        }
        
        // Update column name in pengaduan table if the old column exists
        if (Schema::hasTable('pengaduan') && Schema::hasColumn('pengaduan', 'kategoripelaporid')) {
            Schema::table('pengaduan', function (Blueprint $table) {
                $table->renameColumn('kategoripelaporid', 'kategoritamuid');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert column name in pengaduan table if new column exists
        if (Schema::hasTable('pengaduan') && Schema::hasColumn('pengaduan', 'kategoritamuid')) {
            Schema::table('pengaduan', function (Blueprint $table) {
                $table->renameColumn('kategoritamuid', 'kategoripelaporid');
            });
        }
        
        // Revert column name in layanan_ult table if new column exists
        if (Schema::hasTable('layanan_ult') && Schema::hasColumn('layanan_ult', 'kategoritamuid')) {
            Schema::table('layanan_ult', function (Blueprint $table) {
                $table->renameColumn('kategoritamuid', 'kategoripelaporid');
            });
        }
        
        // Rename table back only if kategori_tamu exists and kategori_pelapor doesn't exist
        if (Schema::hasTable('kategori_tamu') && !Schema::hasTable('kategori_pelapor')) {
            Schema::rename('kategori_tamu', 'kategori_pelapor');
        }
    }
};
