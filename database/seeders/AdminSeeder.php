<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('ADMIN_PASSWORD');

        if (empty($password)) {
            throw new RuntimeException('ADMIN_PASSWORD is not configured.');
        }

        User::firstOrCreate(
            ['email' => 'admin@ecloria.ma'],
            [
                'first_name' => 'Super',
                'last_name' => 'Admin',
                'phone' => '+212600000000',
                'password' => Hash::make($password),
                'role' => 'admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
