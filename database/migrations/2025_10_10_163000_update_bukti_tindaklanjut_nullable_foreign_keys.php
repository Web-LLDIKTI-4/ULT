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
        Schema::table('bukti_tindaklanjut', function (Blueprint $table) {
            // Drop existing foreign key constraints if they exist
            try {
                $table->dropForeign(['pengaduanid']);
            } catch (Exception $e) {
                // Foreign key might not exist, continue
            }
            
            try {
                $table->dropForeign(['layananultid']);
            } catch (Exception $e) {
                // Foreign key might not exist, continue
            }

            // Make columns nullable if they aren't already
            $table->unsignedBigInteger('pengaduanid')->nullable()->change();
            $table->unsignedBigInteger('layananultid')->nullable()->change();

            // Add foreign key constraints with cascade delete
            $table->foreign('pengaduanid')
                  ->references('id')
                  ->on('pengaduan')
                  ->onDelete('cascade');
                  
            $table->foreign('layananultid')
                  ->references('id')
                  ->on('layanan_ult')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bukti_tindaklanjut', function (Blueprint $table) {
            // Drop foreign key constraints
            $table->dropForeign(['pengaduanid']);
            $table->dropForeign(['layananultid']);
            
            // Make columns non-nullable (restore original state)
            $table->unsignedBigInteger('pengaduanid')->nullable(false)->change();
            $table->unsignedBigInteger('layananultid')->nullable(false)->change();
        });
    }
};
