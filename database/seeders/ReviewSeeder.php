<?php

namespace Database\Seeders;

use App\Models\Review;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        // Находим завершенные проекты с принятой заявкой
        $completedProjects = Project::where('status', 'completed')
            ->whereHas('bids', function ($query) {
                $query->where('status', 'accepted');
            })->get();

        foreach ($completedProjects as $project) {
            $acceptedBid = $project->bids()->where('status', 'accepted')->first();

            if (!$acceptedBid) continue;

            // Отзыв заказчика о фрилансере
            Review::create([
                'project_id' => $project->id,
                'author_id' => $project->client_id,
                'target_user_id' => $acceptedBid->freelancer_id,
                'comment' => $this->generateClientReview(),
                'rating' => rand(4, 5),
                'type' => 'client_to_freelancer',
                'is_approved' => true,
                'approved_at' => now(),
            ]);

            // Отзыв фрилансера о заказчике (не всегда)
            if (rand(0, 1)) {
                Review::create([
                    'project_id' => $project->id,
                    'author_id' => $acceptedBid->freelancer_id,
                    'target_user_id' => $project->client_id,
                    'comment' => $this->generateFreelancerReview(),
                    'rating' => rand(4, 5),
                    'type' => 'freelancer_to_client',
                    'is_approved' => true,
                    'approved_at' => now(),
                ]);
            }
        }
    }

    private function generateClientReview(): string
    {
        $reviews = [
            'Отличный исполнитель! Работа выполнена качественно и в срок. Рекомендую!',
            'Профессионал своего дела. Все требования были учтены, результат превзошел ожидания.',
            'Приятно работать с ответственным специалистом. Обязательно обращусь еще.',
            'Работа выполнена на высоком уровне. Коммуникация была четкой, сроки соблюдены.',
            'Спасибо за качественную работу! Исполнитель проявил инициативу и предложил полезные улучшения.'
        ];
        return $reviews[array_rand($reviews)];
    }

    private function generateFreelancerReview(): string
    {
        $reviews = [
            'Отличный заказчик! Четкое ТЗ, своевременная обратная связь, оплата без задержек.',
            'Приятно работать с адекватным клиентом. Все пожелания были понятны и выполнимы.',
            'Заказчик всегда был на связи, предоставил все необходимые материалы. Рекомендую!',
            'Профессиональный подход к проекту. Ясные требования и своевременные выплаты.',
            'Спасибо за сотрудничество! Надеюсь на дальнейшее взаимодействие.'
        ];
        return $reviews[array_rand($reviews)];
    }
}
