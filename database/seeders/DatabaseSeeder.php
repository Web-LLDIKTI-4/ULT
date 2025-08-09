<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        echo "🚀 Memulai migrasi LLDIKTI → Rektorat...\n\n";

        // Jalankan seeder untuk struktur rektorat
        $this->call([
            RoleSeederRektorat::class,
            DasarHukumSeederRektorat::class,
            KlasifikasiSeederRektorat::class,
            ProfilSeederRektorat::class,
            UserSeederRektorat::class,
        ]);

        echo "\n✅ Migrasi selesai! Sistem arsip rektorat siap digunakan.\n";
        echo "==========================================\n";
        echo "AKUN LOGIN BARU:\n";
        echo "Super Admin: kabag_kampus / kabag123\n";
        echo "Super Admin: tim_it / admin123\n";
        echo "Rektor: rektor / rektor123\n";
        echo "Arsiparis: arsiparis / arsip123\n";
        echo "Operator: op_akademik / operator123\n";
        echo "==========================================\n";
    }
}
