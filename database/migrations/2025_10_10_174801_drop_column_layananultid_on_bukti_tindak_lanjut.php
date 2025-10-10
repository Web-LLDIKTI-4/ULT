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
            // Drop foreign key constraint first
            $table->dropForeign(['layananultid']);
            // Then drop the column
            $table->dropColumn('layananultid');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bukti_tindaklanjut', function (Blueprint $table) {
            $table->foreignId('layananultid')->nullable()->after('pengaduanid')->constrained('layanan_ult')->onDelete('cascade');
        });
    }
};
