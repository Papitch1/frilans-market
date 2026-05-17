<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_client')->default(true)->after('email');
            $table->decimal('balance', 10, 2)->default(0)->after('is_client');
            $table->decimal('hourly_rate', 10, 2)->nullable()->after('balance');
            $table->integer('completed_projects')->default(0)->after('hourly_rate');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['is_client', 'balance', 'hourly_rate', 'completed_projects']);
        });
    }
};
