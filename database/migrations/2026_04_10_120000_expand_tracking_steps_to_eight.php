<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Inserta dos pasos en el flujo (3 y 6) y renombra el resto vía constantes de aplicación.
     * Remapea datos existentes: antiguo 3→4, 4→5, 5→7, 6→8 (1 y 2 sin cambio).
     */
    public function up(): void
    {
        DB::statement('
            UPDATE intake_submissions
            SET tracking_step = CASE tracking_step
                WHEN 6 THEN 8
                WHEN 5 THEN 7
                WHEN 4 THEN 5
                WHEN 3 THEN 4
                ELSE tracking_step
            END
            WHERE tracking_step BETWEEN 3 AND 6
        ');

        DB::statement('
            UPDATE submission_tracking_logs
            SET step = CASE step
                WHEN 6 THEN 8
                WHEN 5 THEN 7
                WHEN 4 THEN 5
                WHEN 3 THEN 4
                ELSE step
            END
            WHERE step BETWEEN 3 AND 6
        ');
    }

    /**
     * Revierte solo filas que fueron remapeadas por up() (4, 5, 7, 8).
     * Valores 3 o 6 del esquema nuevo no se alteran aquí.
     */
    public function down(): void
    {
        DB::statement('
            UPDATE intake_submissions
            SET tracking_step = CASE tracking_step
                WHEN 8 THEN 6
                WHEN 7 THEN 5
                WHEN 5 THEN 4
                WHEN 4 THEN 3
                ELSE tracking_step
            END
            WHERE tracking_step IN (4, 5, 7, 8)
        ');

        DB::statement('
            UPDATE submission_tracking_logs
            SET step = CASE step
                WHEN 8 THEN 6
                WHEN 7 THEN 5
                WHEN 5 THEN 4
                WHEN 4 THEN 3
                ELSE step
            END
            WHERE step IN (4, 5, 7, 8)
        ');
    }
};
