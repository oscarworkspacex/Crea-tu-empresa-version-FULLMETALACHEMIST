<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notaries', function (Blueprint $table) {
            $table->string('type', 20)->default('notary')->after('email');
            $table->index('type');
        });
    }

    public function down(): void
    {
        Schema::table('notaries', function (Blueprint $table) {
            $table->dropIndex(['type']);
            $table->dropColumn('type');
        });
    }
};
