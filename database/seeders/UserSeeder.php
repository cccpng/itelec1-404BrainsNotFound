<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed the application's CCS lab staff and admin users.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'CCS Lab Administrator',
                'email' => 'admin@ccs.edu.ph',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ],
            [
                'name' => 'CCS Lab Staff',
                'email' => 'staff@ccs.edu.ph',
                'password' => Hash::make('password'),
                'role' => 'staff',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => $user['password'],
                    'role' => $user['role'],
                ]
            );
        }
    }
}
