<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $adminEmail = 'admin@legalflow.com';

        if (User::where('email', $adminEmail)->exists()) {
            return;
        }

        $admin = User::create([
            'name' => 'Administrador',
            'email' => $adminEmail,
            'password' => Hash::make('admin123'),
            'email_verified_at' => now(),
        ]);

        $admin->assignRole('admin');
    }
}
