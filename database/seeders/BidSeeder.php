<?php

namespace Database\Seeders;

use App\Models\Bid;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;

class BidSeeder extends Seeder
{
    public function run(): void
    {
        // Получаем проекты
        $projects = Project::all();

        // Получаем фрилансеров - используем user_type вместо is_client
        $freelancers = User::where('user_type', 'freelancer')->get();

        // Проверяем, есть ли данные
        if ($projects->isEmpty() || $freelancers->isEmpty()) {
            $this->command->info('Недостаточно данных для создания заявок.');
            $this->command->info('Сначала запустите UserSeeder и ProjectSeeder.');
            return;
        }

        // Создаем заявки для каждого проекта (2-5 заявок на проект)
        foreach ($projects as $project) {
            if ($project->status === 'draft') {
                continue; // Пропускаем черновики
            }

            $numBids = rand(2, 5);
            $selectedFreelancers = $freelancers->random(min($numBids, $freelancers->count()));

            foreach ($selectedFreelancers as $freelancer) {
                // Проверяем, не оставлял ли уже фрилансер заявку на этот проект
                $existingBid = Bid::where('project_id', $project->id)
                    ->where('freelancer_id', $freelancer->id)
                    ->first();

                if ($existingBid) {
                    continue;
                }

                Bid::create([
                    'project_id' => $project->id,
                    'freelancer_id' => $freelancer->id,
                    'amount' => $project->budget * (rand(70, 120) / 100), // Предложение ±30% от бюджета
                    'delivery_time' => rand(
                        max(7, (int)($project->deadline->diffInDays(now()) * 0.5)),
                        (int)($project->deadline->diffInDays(now()) * 0.8)
                    ),
                    'proposal' => $this->generateProposal($project->title, $freelancer->name),
                    'status' => $this->getRandomStatus(),
                ]);
            }

            // Обновляем счетчик заявок в проекте
            $project->update([
                'bids_count' => Bid::where('project_id', $project->id)->count()
            ]);
        }

        // Создаем несколько принятых заявок
        $this->createAcceptedBids($projects, $freelancers);
    }

    private function generateProposal(string $projectTitle, string $freelancerName): string
    {
        $proposals = [
            "Здравствуйте! Прочитал описание проекта '$projectTitle' и готов взяться за выполнение. Имею соответствующий опыт и навыки.",
            "Приветствую! Заинтересовался вашим проектом '$projectTitle'. Предлагаю свои услуги, так как имею опыт в данной сфере.",
            "Добрый день! Вижу, что вы ищете исполнителя для '$projectTitle'. Я $freelancerName, и мне интересен ваш проект.",
            "Здравствуйте! Изучил требования к проекту '$projectTitle' и готов предложить решение. Работаю быстро и качественно.",
            "Привет! Заинтересовал проект '$projectTitle'. Имею необходимый опыт и могу выполнить работу в срок."
        ];

        return $proposals[array_rand($proposals)];
    }

    private function getRandomStatus(): string
    {
        $statuses = ['pending', 'pending', 'pending', 'accepted', 'rejected'];
        return $statuses[array_rand($statuses)];
    }

    private function createAcceptedBids($projects, $freelancers): void
    {
        // Выбираем 3 проекта для принятия заявок
        $projectsForAcceptance = $projects->where('status', 'open')->random(min(3, $projects->count()));

        foreach ($projectsForAcceptance as $project) {
            // Находим заявки по этому проекту
            $bids = Bid::where('project_id', $project->id)->get();

            if ($bids->isEmpty()) {
                continue;
            }

            // Выбираем случайную заявку для принятия
            $bidToAccept = $bids->random();

            // Обновляем статус проекта и заявки
            $project->update(['status' => 'in_progress']);
            $bidToAccept->update([
                'status' => 'accepted',
                'accepted_at' => now()
            ]);

            // Отклоняем остальные заявки по этому проекту
            Bid::where('project_id', $project->id)
                ->where('id', '!=', $bidToAccept->id)
                ->update(['status' => 'rejected']);
        }
    }
}
