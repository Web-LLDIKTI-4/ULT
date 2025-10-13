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
        // 1. Create pengaduan_klasifikasi_layanan pivot table
        Schema::create('pengaduan_klasifikasi_layanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengaduanid')->constrained('pengaduan')->onDelete('cascade');
            $table->foreignId('klasifikasilayananid')->constrained('klasifikasi_layanan')->onDelete('cascade');
            $table->timestamps();
            
            // Prevent duplicate entries with custom index name
            $table->unique(['pengaduanid', 'klasifikasilayananid'], 'pengaduan_klasifikasi_unique');
        });

        // 2. Create pengaduan_tim_kerja pivot table
        Schema::create('pengaduan_tim_kerja', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengaduanid')->constrained('pengaduan')->onDelete('cascade');
            $table->foreignId('timkerjaid')->constrained('tim_kerja')->onDelete('cascade');
            $table->timestamps();
            
            // Prevent duplicate entries with custom index name
            $table->unique(['pengaduanid', 'timkerjaid'], 'pengaduan_timkerja_unique');
        });

        // 3. Create pengaduan_file_penyelesaian table
        Schema::create('pengaduan_file_penyelesaian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengaduanid')->constrained('pengaduan')->onDelete('cascade');
            $table->string('nama_file');
            $table->string('path_file');
            $table->bigInteger('ukuran_file'); // in bytes
            $table->string('tipe_file');
            $table->timestamps();
        });

        // 4. Remove columns from pengaduan table
        Schema::table('pengaduan', function (Blueprint $table) {
            // Drop foreign key constraints first if they exist
            if (Schema::hasColumn('pengaduan', 'klasifikasilayananid')) {
                $table->dropForeign(['klasifikasilayananid']);
                $table->dropColumn('klasifikasilayananid');
            }
            
            if (Schema::hasColumn('pengaduan', 'timkerjaid')) {
                $table->dropForeign(['timkerjaid']);
                $table->dropColumn('timkerjaid');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 1. Restore columns to pengaduan table
        Schema::table('pengaduan', function (Blueprint $table) {
            $table->foreignId('klasifikasilayananid')->nullable()->constrained('klasifikasi_layanan');
            $table->foreignId('timkerjaid')->nullable()->constrained('tim_kerja');
        });

        // 2. Drop the new tables
        Schema::dropIfExists('pengaduan_file_penyelesaian');
        Schema::dropIfExists('pengaduan_tim_kerja');
        Schema::dropIfExists('pengaduan_klasifikasi_layanan');
    }
};
