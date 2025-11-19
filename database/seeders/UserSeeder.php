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
            ]
        ];

        foreach ($data as $user) {
            User::create($user);
        }
    }
}
