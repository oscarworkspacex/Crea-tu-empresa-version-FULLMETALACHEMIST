<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class SyncClientUserRolesSeeder extends Seeder
{
    /**
     * Asigna el rol "user" a cuentas que no son admin ni revisor (p. ej. registros previos a Google con rol).
     */
    public function run(): void
    {
        User::query()->orderBy('id')->each(function (User $user): void {
            if ($user->hasAnyRole(['admin', 'reviewer'])) {
                return;
            }

            if (! $user->hasRole('user')) {
                $user->assignRole('user');
            }
        });
    }
}
