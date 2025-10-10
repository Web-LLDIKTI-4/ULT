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
            $table->dropForeign(['timkerjaid']);
            // Then drop the column
            $table->dropColumn('timkerjaid');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('layanan_ult', function (Blueprint $table) {
            // Add back the column
            $table->foreignId('timkerjaid')->after('jenislayananid')->constrained('tim_kerja')->onDelete('cascade');
        });
    }
};
