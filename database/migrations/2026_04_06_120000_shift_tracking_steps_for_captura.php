<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Inserta el paso 1 "Captura de información" y desplaza los pasos 1–5 existentes a 2–6.
     */
    public function up(): void
    {
        DB::table('intake_submissions')->where('tracking_step', '>=', 1)->increment('tracking_step');

        DB::table('intake_submissions')->where('tracking_step', 0)->update(['tracking_step' => 1]);

        DB::table('submission_tracking_logs')->where('step', '>=', 1)->increment('step');
    }

    /**
     * No revierte el paso 0→1 en expedientes (indistinguible de un antiguo paso 1).
     */
    public function down(): void
    {
        DB::table('submission_tracking_logs')->where('step', '>=', 2)->decrement('step');

        DB::table('intake_submissions')->where('tracking_step', '>=', 2)->decrement('tracking_step');
    }
};
