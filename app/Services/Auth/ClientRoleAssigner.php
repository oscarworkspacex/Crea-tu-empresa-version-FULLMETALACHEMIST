<?php

namespace App\Services\Auth;

use App\Models\User;
use Spatie\Permission\Models\Role;

/**
 * Garantiza que las cuentas de cliente tengan el rol Spatie "user".
 * No modifica administradores ni revisores.
 * Si el rol "user" no existe todavía (p. ej. BD recién montada sin seeders),
 * lo crea para evitar fallos en el flujo de autenticación.
 */
class ClientRoleAssigner
{
    public function ensure(User $user): void
    {
        if ($user->hasAnyRole(['admin', 'reviewer'])) {
            return;
        }

        if (! $user->hasRole('user')) {
            Role::findOrCreate('user', 'web');
            $user->assignRole('user');
        }
    }
}
