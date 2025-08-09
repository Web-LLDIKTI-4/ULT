<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeederRektorat extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hapus users lama kecuali yang akan diupdate
        // Hapus constraint sementara
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('users')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $users = [
            // ARSIPARIS
            [
                'id' => 1,
                'nama_user' => 'Arsiparis Rektorat',
                'username' => 'arsiparis',
                'password' => Hash::make('123'),
                'role' => 1, // Arsiparis
                'foto' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
            // SUPER ADMIN (2 user: Kabag & Tim IT)
            [
                'id' => 2,
                'nama_user' => 'Kepala Bagian Umum',
                'username' => 'kabag',
                'password' => Hash::make('123'),
                'role' => 2, // Super Admin
                'foto' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'nama_user' => 'Tim IT Kampus',
                'username' => 'tim_it',
                'password' => Hash::make('123'),
                'role' => 2, // Super Admin
                'foto' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
            // REKTOR
            [
                'id' => 4,
                'nama_user' => 'Rektor Universitas',
                'username' => 'rektor',
                'password' => Hash::make('123'),
                'role' => 3, // Rektor
                'foto' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
            // OPERATOR (Berbagai Bagian)
            [
                'id' => 5,
                'nama_user' => 'Operator Bag. Akademik',
                'username' => 'akademik',
                'password' => Hash::make('123'),
                'role' => 4, // Operator
                'foto' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 6,
                'nama_user' => 'Operator Bag. Keuangan',
                'username' => 'keuangan',
                'password' => Hash::make('123'),
                'role' => 4, // Operator
                'foto' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 7,
                'nama_user' => 'Operator Bag. Kepegawaian',
                'username' => 'kepegawaian',
                'password' => Hash::make('123'),
                'role' => 4, // Operator
                'foto' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 8,
                'nama_user' => 'Operator Bag. Kemahasiswaan',
                'username' => 'kemahasiswaan',
                'password' => Hash::make('123'),
                'role' => 4, // Operator
                'foto' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($users as $user) {
            DB::table('users')->insert($user);
        }

        echo "✅ Users rektorat berhasil dibuat!\n";
    }
}
