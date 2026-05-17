<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Создаем таблицу проектов
     */
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();

            // Внешние ключи
            $table->foreignId('client_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');

            // Основная информация о проекте
            $table->string('title'); // Заголовок проекта
            $table->string('slug')->unique();
            $table->text('description'); // Подробное описание
            $table->decimal('budget', 10, 2); // Бюджет
            $table->date('deadline'); // Срок выполнения
            $table->enum('status', ['open', 'in_progress', 'completed', 'cancelled', 'draft'])->default('open');

            // Требуемые навыки
            $table->json('skills_required')->nullable();

            // Дополнительная информация
            $table->integer('views')->default(0); // Количество просмотров
            $table->integer('bids_count')->default(0); // Количество заявок
            $table->timestamp('published_at')->nullable(); // Дата публикации

            $table->timestamps();

            // Индексы для оптимизации
            $table->index(['status', 'published_at']);
            $table->index(['category_id', 'status']);
            $table->index(['client_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
