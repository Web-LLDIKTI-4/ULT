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
        Schema::table('penerimaan_berkas_non_ult', function (Blueprint $table) {
            // Add new columns first
            if (!Schema::hasColumn('penerimaan_berkas_non_ult', 'asal_pengirim')) {
                $table->string('asal_pengirim')->nullable()->after('tujuan');
            }
            
            if (!Schema::hasColumn('penerimaan_berkas_non_ult', 'namapenerimaid')) {
                $table->foreignId('namapenerimaid')->nullable()->after('userid')->onDelete('set null');
            }
            
            if (!Schema::hasColumn('penerimaan_berkas_non_ult', 'tujuanpenerimaid')) {
                $table->foreignId('tujuanpenerimaid')->nullable()->after('namapenerimaid')->onDelete('set null');
            }
        });
        
        // Add foreign key constraints after columns are created
        Schema::table('penerimaan_berkas_non_ult', function (Blueprint $table) {
            if (Schema::hasColumn('penerimaan_berkas_non_ult', 'namapenerimaid')) {
                $table->foreign('namapenerimaid')->references('id')->on('nama_penerima_berkas')->onDelete('set null');
            }
            
            if (Schema::hasColumn('penerimaan_berkas_non_ult', 'tujuanpenerimaid')) {
                $table->foreign('tujuanpenerimaid')->references('id')->on('tujuan_penerima_berkas')->onDelete('set null');
            }
        });
        
        // Drop old columns last
        Schema::table('penerimaan_berkas_non_ult', function (Blueprint $table) {
            if (Schema::hasColumn('penerimaan_berkas_non_ult', 'nama_penerima')) {
                $table->dropColumn('nama_penerima');
            }
            
            if (Schema::hasColumn('penerimaan_berkas_non_ult', 'tujuan')) {
                $table->dropColumn('tujuan');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penerimaan_berkas_non_ult', function (Blueprint $table) {
            // Drop foreign keys first
            if (Schema::hasColumn('penerimaan_berkas_non_ult', 'namapenerimaid')) {
                $table->dropForeign(['namapenerimaid']);
                $table->dropColumn('namapenerimaid');
            }
            
            if (Schema::hasColumn('penerimaan_berkas_non_ult', 'tujuanpenerimaid')) {
                $table->dropForeign(['tujuanpenerimaid']);
                $table->dropColumn('tujuanpenerimaid');
            }
            
            if (Schema::hasColumn('penerimaan_berkas_non_ult', 'asal_pengirim')) {
                $table->dropColumn('asal_pengirim');
            }
            
            // Restore old columns
            if (!Schema::hasColumn('penerimaan_berkas_non_ult', 'nama_penerima')) {
                $table->string('nama_penerima')->nullable();
            }
            
            if (!Schema::hasColumn('penerimaan_berkas_non_ult', 'tujuan')) {
                $table->string('tujuan');
            }
        });
    }
};
