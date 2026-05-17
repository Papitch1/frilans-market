<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Добавляем поля для GitHub OAuth
            $table->string('github_id')->nullable()->after('password');
            $table->string('github_username')->nullable()->after('github_id');
            $table->string('github_avatar')->nullable()->after('github_username');

            // Также убедитесь, что есть поля для ролей
            if (!Schema::hasColumn('users', 'user_type')) {
                $table->string('user_type')->default('client')->after('email');
            }

            if (!Schema::hasColumn('users', 'is_client')) {
                $table->boolean('is_client')->default(true)->after('user_type');
            }

            // Поле email_verified_at должно быть у всех
            if (!Schema::hasColumn('users', 'email_verified_at')) {
                $table->timestamp('email_verified_at')->nullable()->after('email');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Удаляем только GitHub поля, остальные оставляем
            $table->dropColumn(['github_id', 'github_username', 'github_avatar']);

            // Поля user_type и is_client НЕ удаляем - они нужны для системы
        });
    }
};
