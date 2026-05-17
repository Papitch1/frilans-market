<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Создаем таблицу отзывов
     */
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();

            // Внешние ключи
            $table->foreignId('project_id')->constrained('projects')->onDelete('cascade');
            $table->foreignId('client_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('freelancer_id')->constrained('users')->onDelete('cascade');

            // Содержание отзыва
            $table->text('comment'); // Текст отзыва
            $table->tinyInteger('rating')->unsigned(); // Рейтинг от 1 до 5

            // Тип отзыва (заказчик о фрилансере или наоборот)
            $table->enum('type', ['client_to_freelancer', 'freelancer_to_client']);

            // Модерация
            $table->boolean('is_approved')->default(true); // Одобрен ли отзыв
            $table->timestamp('approved_at')->nullable(); // Дата одобрения

            // Уникальный индекс - один автор может оставить только один отзыв на проект
            $table->unique(['project_id', 'client_id']);
            // Индексы для оптимизации
            $table->index(['freelancer_id', 'is_approved']);
            $table->index(['client_id', 'created_at']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
