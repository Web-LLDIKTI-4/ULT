<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeederRektorat extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Update existing roles untuk struktur rektorat
        $roles = [
            ['id' => 1, 'nama' => 'Arsiparis', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'nama' => 'Super Admin', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'nama' => 'Rektor', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'nama' => 'Operator', 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach ($roles as $role) {
            DB::table('role')->updateOrInsert(
                ['id' => $role['id']], 
                $role
            );
        }

        echo "✅ Role rektorat berhasil diupdate!\n";
    }
}
