<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Marca cuándo el usuario configuró por última vez su propia contraseña.
     * Se usa para distinguir usuarios con contraseña real (registro/reset/cambio manual)
     * de usuarios que solo entraron por Google (a los que se les generó una contraseña
     * aleatoria internamente y que por tanto aún no pueden iniciar sesión con email+contraseña).
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('password_set_at')->nullable()->after('password');
        });

        // Backfill: cualquier usuario existente sin google_id se asume que
        // configuró su contraseña manualmente en el registro clásico.
        DB::table('users')
            ->whereNull('google_id')
            ->whereNull('password_set_at')
            ->update(['password_set_at' => DB::raw('COALESCE(updated_at, created_at)')]);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('password_set_at');
        });
    }
};
