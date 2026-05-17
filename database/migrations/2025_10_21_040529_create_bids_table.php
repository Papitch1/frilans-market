<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Создаем таблицу заявок
     */
    public function up(): void
    {
        Schema::create('bids', function (Blueprint $table) {
            $table->id();

            // Внешние ключи
            $table->foreignId('project_id')->constrained('projects')->onDelete('cascade');
            $table->foreignId('freelancer_id')->constrained('users')->onDelete('cascade');

            // Предложение фрилансера
            $table->text('proposal'); // Текст заявки
            $table->decimal('amount', 10, 2); // Предлагаемая сумма
            $table->integer('delivery_time'); // Срок выполнения в днях

            // Статус заявки
            $table->enum('status', ['pending','accepted','rejected','withdrawn'])->default('pending');

            // Дополнительная информация
            $table->text('client_feedback')->nullable(); // Отзыв заказчика
            $table->timestamp('accepted_at')->nullable(); // Дата принятия

            $table->timestamps();

            // Уникальный индекс - один фрилансер может подать только одну заявку на проект
            $table->unique(['project_id', 'freelancer_id']);

            // Индексы для оптимизации
            $table->index(['freelancer_id', 'status']);
            $table->index(['project_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bids');
    }
};
