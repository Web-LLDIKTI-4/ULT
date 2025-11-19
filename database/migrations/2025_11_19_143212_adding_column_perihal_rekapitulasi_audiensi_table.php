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
        Schema::table('rekapitulasi_audiensi', function (Blueprint $table) {
            $table->text('perihal')->nullable()->after('tanggal_audiensi');
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rekapitulasi_audiensi', function (Blueprint $table) {
            $table->dropColumn('perihal');
        });
    }
};
