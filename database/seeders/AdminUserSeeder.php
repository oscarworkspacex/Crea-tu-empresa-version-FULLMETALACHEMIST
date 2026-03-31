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

        // updateOrCreate: si el correo ya existía (factory, Google, migración), sincroniza contraseña y rol.
        $admin = User::updateOrCreate(
            ['email' => $adminEmail],
            [
                'name' => 'Administrador',
                'password' => Hash::make('admin123'),
                'email_verified_at' => now(),
            ],
        );

        $admin->syncRoles(['admin']);
    }
}
