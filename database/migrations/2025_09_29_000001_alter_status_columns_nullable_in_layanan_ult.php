<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('layanan_ult', function (Blueprint $table) {
            // Pastikan constraint di-drop sebelum ubah kolom
            try { $table->dropForeign(['statuspengaduanid']); } catch (\Throwable $e) {}
            try { $table->dropForeign(['statustindaklanjutid']); } catch (\Throwable $e) {}
        });

        Schema::table('layanan_ult', function (Blueprint $table) {
            // Jadikan kolom nullable bila sebelumnya NOT NULL
            $table->unsignedBigInteger('statuspengaduanid')->nullable()->change();
            $table->unsignedBigInteger('statustindaklanjutid')->nullable()->change();
        });

        Schema::table('layanan_ult', function (Blueprint $table) {
            // Tambahkan kembali foreign key
            $table->foreign('statuspengaduanid')->references('id')->on('status_pengaduan')->onDelete('cascade');
            $table->foreign('statustindaklanjutid')->references('id')->on('status_tindaklanjut')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('layanan_ult', function (Blueprint $table) {
            try { $table->dropForeign(['statuspengaduanid']); } catch (\Throwable $e) {}
            try { $table->dropForeign(['statustindaklanjutid']); } catch (\Throwable $e) {}
        });

        Schema::table('layanan_ult', function (Blueprint $table) {
            // Kembalikan ke NOT NULL (sesuaikan kebutuhan)
            $table->unsignedBigInteger('statuspengaduanid')->nullable(false)->change();
            $table->unsignedBigInteger('statustindaklanjutid')->nullable()->change();
        });

        Schema::table('layanan_ult', function (Blueprint $table) {
            $table->foreign('statuspengaduanid')->references('id')->on('status_pengaduan')->onDelete('cascade');
            $table->foreign('statustindaklanjutid')->references('id')->on('status_tindaklanjut')->onDelete('cascade');
        });
    }
};
