<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('SEED_ADMIN_EMAIL', 'admin@spbu.local');
        $password = env('SEED_ADMIN_PASSWORD', 'SpbuNunukan2026!');

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Administrator',
                'password' => Hash::make($password),
                'role' => User::ROLE_ADMIN,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $this->command?->warn("Akun admin: {$email}");
        $this->command?->warn('Ubah kata sandi setelah login pertama.');
    }
}
