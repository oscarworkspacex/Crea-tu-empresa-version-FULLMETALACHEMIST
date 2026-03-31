<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('intake_submissions', function (Blueprint $table) {
            $table->unsignedTinyInteger('tracking_step')->default(0)->after('review_status');
            $table->index('tracking_step');
        });

        Schema::create('submission_tracking_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('intake_submission_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('step');
            $table->string('action', 40);
            $table->text('note')->nullable();
            $table->foreignId('changed_by')->constrained('users')->cascadeOnDelete();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['intake_submission_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('submission_tracking_logs');

        Schema::table('intake_submissions', function (Blueprint $table) {
            $table->dropIndex(['tracking_step']);
            $table->dropColumn('tracking_step');
        });
    }
};
