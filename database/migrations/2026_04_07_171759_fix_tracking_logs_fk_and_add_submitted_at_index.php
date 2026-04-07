<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('submission_tracking_logs', function (Blueprint $table) {
            $table->dropForeign(['changed_by']);
            $table->foreignId('changed_by')
                ->nullable()
                ->change();
        });

        Schema::table('submission_tracking_logs', function (Blueprint $table) {
            $table->foreign('changed_by')
                ->references('id')
                ->on('users')
                ->nullOnDelete();
        });

        Schema::table('intake_submissions', function (Blueprint $table) {
            $table->index('submitted_at');
        });
    }

    public function down(): void
    {
        Schema::table('intake_submissions', function (Blueprint $table) {
            $table->dropIndex(['submitted_at']);
        });

        Schema::table('submission_tracking_logs', function (Blueprint $table) {
            $table->dropForeign(['changed_by']);
        });

        Schema::table('submission_tracking_logs', function (Blueprint $table) {
            $table->foreignId('changed_by')
                ->nullable(false)
                ->change();
            $table->foreign('changed_by')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();
        });
    }
};
