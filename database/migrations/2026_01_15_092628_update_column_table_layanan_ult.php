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
            // Rename signature_otomatis to signature_otomatis_tamu
            $table->renameColumn('signature_otomatis', 'signature_otomatis_tamu');
            
            // Rename signature_menyerahkan to signature_tamu
            $table->renameColumn('signature_menyerahkan', 'signature_tamu');
            
            // Rename signature_penerima to signature_petugas
            $table->renameColumn('signature_penerima', 'signature_petugas');
            
            // Add new column signature_otomatis_petugas after signature_tamu
            $table->string('signature_otomatis_petugas')->default('TIDAK')->after('signature_tamu');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('layanan_ult', function (Blueprint $table) {
            // Rename signature_otomatis_tamu back to signature_otomatis
            $table->renameColumn('signature_otomatis_tamu', 'signature_otomatis');
            
            // Rename signature_tamu back to signature_menyerahkan
            $table->renameColumn('signature_tamu', 'signature_menyerahkan');
            
            // Rename signature_petugas back to signature_menerima
            $table->renameColumn('signature_petugas', 'signature_menerima');
            
            // Drop the column signature_otomatis_petugas
            $table->dropColumn('signature_otomatis_petugas');
        });
    }
};
