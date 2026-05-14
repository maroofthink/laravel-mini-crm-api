<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name'              => 'Alex Morgan',
                'email'             => 'admin@clientflow.test',
                'password'          => Hash::make('Admin@1234'),
                'role'              => 'admin',
                'is_active'         => true,
                'email_verified_at' => now(),
            ],
            [
                'name'              => 'Jordan Lee',
                'email'             => 'manager@clientflow.test',
                'password'          => Hash::make('Manager@1234'),
                'role'              => 'manager',
                'is_active'         => true,
                'email_verified_at' => now(),
            ],
            [
                'name'              => 'Sam Rivera',
                'email'             => 'staff@clientflow.test',
                'password'          => Hash::make('Staff@1234'),
                'role'              => 'staff',
                'is_active'         => true,
                'email_verified_at' => now(),
            ],
        ];

        foreach ($users as $userData) {
            User::firstOrCreate(['email' => $userData['email']], $userData);
        }

        User::factory()->manager()->count(3)->create();
        User::factory()->staff()->count(5)->create();
    }
}
