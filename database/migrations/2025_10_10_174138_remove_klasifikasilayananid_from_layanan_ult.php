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
        Schema::table('layanan_ult', function (Blueprint $table) {
            // Drop foreign key constraint first
            $table->dropForeign(['klasifikasilayananid']);
            // Then drop the column
            $table->dropColumn('klasifikasilayananid');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('layanan_ult', function (Blueprint $table) {
            // Add back the column
            $table->foreignId('klasifikasilayananid')->after('kategoritamuid')->constrained('klasifikasi_layanan')->onDelete('cascade');
        });
    }
};
