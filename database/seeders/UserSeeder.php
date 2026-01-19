<?php

namespace Database\Seeders;

use App\Models\User;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'roleid' => 1,
                'name' => 'Superadmin',
                'username' => 'superadmin',
                'email' => 'superadmin@example.com',
                'phone' => '081234567890',
                'password' => Hash::make('123'),
                'status_account' => null,
            ],
            [
                'roleid' => 2,
                'name' => 'Sekretaris',
                'username' => 'sekretaris',
                'email' => 'sekretaris@example.com',
                'phone' => '081234567892',
                'password' => Hash::make('123'),
                'status_account' => null,
            ],
            [
                'roleid' => 3,
                'name' => 'Operator Layanan Informasi',
                'username' => 'oplayananinformasi',
                'email' => 'oplayananinformasi@example.com',
                'phone' => '081234567893',
                'password' => Hash::make('123'),
                'status_account' => null,
            ],
            [
                'roleid' => 4,
                'name' => 'Operator ULT',
                'username' => 'opult',
                'email' => 'opult@example.com',
                'phone' => '081234567894',
                'password' => Hash::make('123'),
                'status_account' => null,
            ],
            [
                'roleid' => 5,
                'name' => 'Kabag',
                'username' => 'kabag',
                'email' => 'kabag@example.com',
                'phone' => '081234567895',
                'password' => Hash::make('123'),
                'status_account' => null,
            ],
            [
                'roleid' => 7,
                'name' => 'Admin Pengaduan dan ULT',
                'username' => 'adminpengaduanult',
                'email' => 'adminpengaduanult@example.com',
                'phone' => '081234567896',
                'password' => Hash::make('123'),
                'status_account' => null,
            ],
            [
                'roleid' => 8,
                'name' => 'Operator Register PP',
                'username' => 'opregisterpp',
                'email' => 'opregisterpp@example.com',
                'phone' => '081234567898',
                'password' => Hash::make('123'),
                'status_account' => null,
            ],
            [
                'roleid' => 9,
                'name' => 'Operator Persuratan ULT',
                'username' => 'oppersuratanult',
                'email' => 'oppersuratanult@example.com',
                'phone' => '081234567899',
                'password' => Hash::make('123'),
                'status_account' => null,
            ],
            [
                'roleid' => 10,
                'name' => 'Operator Persuratan Non ULT',
                'username' => 'oppersuratannonult',
                'email' => 'oppersuratannonult@example.com',
                'phone' => '081234567900',
                'password' => Hash::make('123'),
                'status_account' => null,
            ], 
            [
                'roleid' => 11,
                'name' => 'Operator kegiatan',
                'username' => 'opkegiatan',
                'email' => 'opkegiatan@example.com',
                'phone' => '081234567891',
                'password' => Hash::make('123'),
                'status_account' => null,
            ]
        ];

        foreach ($data as $user) {
            User::create($user);
        }
    }
}
