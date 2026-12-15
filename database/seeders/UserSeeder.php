<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admins = [
            [
                'email' => 'admin@example.com',
                'name'  => 'Admin User',
                'role'  => 'admin',
            ],
            [
                'email' => 'teknikadmin@example.com',
                'name'  => 'Teknik admin',
                'role'  => 'admin',
            ],
        ];

        foreach ($admins as $userData) {
            User::updateOrCreate(
                ['email' => $userData['email']],
                [
                    'name'     => $userData['name'],
                    'role'     => $userData['role'],
                    'status'   => 'aktif',
                    'password' => Hash::make('password'),
                ]
            );
        }
    }
}
