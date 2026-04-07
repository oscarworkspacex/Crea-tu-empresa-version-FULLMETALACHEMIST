<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->morphs('payable');
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('mp_preference_id')->nullable();
            $table->string('mp_payment_id')->nullable();

            $table->decimal('amount', 10, 2);
            $table->string('currency', 3)->default('MXN');
            $table->string('status', 20)->default('pending');
            $table->string('description')->default('');

            $table->string('external_reference', 64)->unique();

            $table->string('mp_status', 30)->nullable();
            $table->string('mp_status_detail', 60)->nullable();
            $table->json('mp_response')->nullable();

            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('mp_preference_id');
            $table->index('mp_payment_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
