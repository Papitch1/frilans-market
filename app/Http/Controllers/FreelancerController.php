<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Review;
use App\Models\Project;
use App\Models\Bid;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class FreelancerController extends Controller
{
    /**
     * Показать профиль фрилансера
     */
    public function show($id)
    {
        $freelancer = User::with(['reviewsReceived.author', 'reviewsReceived.project'])
            ->findOrFail($id);

        // Проверяем, что пользователь фрилансер
        if ($freelancer->user_type !== 'freelancer' && $freelancer->user_type !== 'admin') {
            abort(404, 'Пользователь не является фрилансером');
        }

        // Получаем отзывы (только одобренные)
        $reviews = Review::where('freelancer_id', $id)
            ->where('is_approved', true)
            ->with(['author', 'project'])
            ->latest()
            ->paginate(10);

        // Подготавливаем навыки для отображения
        $skillsDisplay = [];
        if ($freelancer->skills) {
            if (is_string($freelancer->skills)) {
                $skillsDisplay = json_decode($freelancer->skills, true) ?: [];
            } elseif (is_array($freelancer->skills)) {
                $skillsDisplay = $freelancer->skills;
            }
        }

        // Дополнительные данные для отображения
        $freelancerData = [
            'id' => $freelancer->id,
            'name' => $freelancer->name,
            'email' => $freelancer->email,
            'avatar' => $freelancer->avatar ?? '/images/default-avatar.jpg',
            'bio' => $freelancer->bio,
            'bio_short' => $freelancer->bio ? substr($freelancer->bio, 0, 150) . '...' : 'Профессиональный фрилансер',
            'rating' => $freelancer->rating ?? 0,
            'hourly_rate' => $freelancer->hourly_rate ?? 0,
            'location' => $freelancer->location ?? 'Россия',
            'joined_at' => $freelancer->created_at ? $freelancer->created_at->format('d.m.Y') : 'Недавно',
            'skills_display' => $skillsDisplay,
            'is_verified' => $freelancer->email_verified_at ? true : false,
            'is_online' => false, // Можно добавить логику онлайн
            'response_time' => '24',
            'english_level' => $freelancer->english_level ?? 'Средний',
            'completed_projects' => $freelancer->completed_projects ?? 0,
        ];

        // Статистика
        $stats = $this->getFreelancerStats($id);

        // Проверяем, может ли текущий пользователь оставить отзыв
        $canLeaveReview = false;
        $userProjects = [];

        if (Auth::check() && Auth::id() !== $freelancer->id) {
            $user = Auth::user();

            // Заказчик может оставить отзыв, если есть завершенные проекты с этим фрилансером
            if ($user->isClient()) {
                $completedProjects = Project::where('client_id', $user->id)
                    ->where('status', 'completed')
                    ->whereHas('bids', function ($query) use ($freelancer) {
                        $query->where('freelancer_id', $freelancer->id)
                            ->where('status', 'accepted');
                    })
                    ->with(['category', 'client'])
                    ->get();

                $canLeaveReview = $completedProjects->count() > 0;
                $userProjects = $completedProjects;

                // Проверяем, не оставлял ли уже отзыв
                $existingReview = Review::where('author_id', $user->id)
                    ->where('freelancer_id', $freelancer->id)
                    ->exists();

                if ($existingReview) {
                    $canLeaveReview = false;
                }
            }
        }

        return Inertia::render('Freelancers/Show', [
            'freelancer' => $freelancerData,
            'reviews' => $reviews,
            'stats' => $stats,
            'background' => [
                'image' => '/images/freelancer-bg.jpg',
                'overlay' => 'linear-gradient(rgba(7, 14, 23, 0.9), rgba(7, 14, 23, 0.7))'
            ],
            'canLeaveReview' => $canLeaveReview,
            'projects' => $userProjects,
            'flash' => session('flash')
        ]);
    }

    /**
     * Получить статистику фрилансера
     */
    private function getFreelancerStats($userId)
    {
        // Завершенные проекты (через принятые заявки)
        $completedProjects = Bid::where('freelancer_id', $userId)
            ->where('status', 'accepted')
            ->whereHas('project', function ($query) {
                $query->where('status', 'completed');
            })
            ->count();

        // Расчет среднего времени выполнения
        $avgDeliveryTime = Bid::where('freelancer_id', $userId)
            ->where('status', 'accepted')
            ->whereNotNull('accepted_at')
            ->whereHas('project', function ($query) {
                $query->whereNotNull('completed_at');
            })
            ->selectRaw('AVG(DATEDIFF(projects.completed_at, bids.accepted_at)) as avg_days')
            ->join('projects', 'bids.project_id', '=', 'projects.id')
            ->value('avg_days');

        // Процент успеха (принятые заявки / все заявки)
        $totalBids = Bid::where('freelancer_id', $userId)->count();
        $acceptedBids = Bid::where('freelancer_id', $userId)->where('status', 'accepted')->count();
        $successRate = $totalBids > 0 ? round(($acceptedBids / $totalBids) * 100) : 0;

        // Средний рейтинг из отзывов
        $avgRating = Review::where('freelancer_id', $userId)
            ->where('is_approved', true)
            ->avg('rating');

        return [
            'completedProjects' => $completedProjects,
            'successRate' => $successRate,
            'avgDeliveryTime' => round($avgDeliveryTime ?? 0),
            'repeatClients' => $this->getRepeatClientsRate($userId),
            'punctuality' => rand(85, 98), // Можно заменить на реальную логику
            'communication' => round($avgRating ?? 0, 1),
            'avgRating' => round($avgRating ?? 0, 1)
        ];
    }

    /**
     * Получить процент повторных клиентов
     */
    private function getRepeatClientsRate($userId)
    {
        // Получаем уникальных клиентов, с которыми работал фрилансер
        $clients = Bid::where('freelancer_id', $userId)
            ->where('status', 'accepted')
            ->with('project')
            ->get()
            ->pluck('project.client_id')
            ->unique();

        $totalClients = $clients->count();

        if ($totalClients === 0) {
            return 0;
        }

        // Считаем, сколько клиентов заказывали больше одного раза
        $repeatClients = 0;
        $clientCounts = [];

        foreach ($clients as $clientId) {
            $clientCounts[$clientId] = ($clientCounts[$clientId] ?? 0) + 1;
        }

        foreach ($clientCounts as $count) {
            if ($count > 1) {
                $repeatClients++;
            }
        }

        return round(($repeatClients / $totalClients) * 100);
    }

    /**
     * Оставить отзыв на фрилансера
     */
    public function storeReview(Request $request, $id)
    {
        $freelancer = User::findOrFail($id);

        // Проверяем, что пользователь не отзывается сам на себя
        if (Auth::id() === $freelancer->id) {
            return back()->withErrors(['error' => 'Вы не можете оставить отзыв самому себе']);
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:10|max:1000',
            // 'project_id' => 'nullable|exists:projects,id'
        ]);

        // Проверяем, есть ли завершенный проект с этим фрилансером
        // $hasCompletedProject = Project::where('client_id', Auth::id())
        //     ->where('status', 'completed')
        //     ->whereHas('bids', function ($query) use ($freelancer) {
        //         $query->where('freelancer_id', $freelancer->id)
        //             ->where('status', 'accepted');
        //     })
        //     ->exists();

        // if (!$hasCompletedProject) {
        //     return back()->withErrors([
        //         'error' => 'Вы можете оставить отзыв только после завершения совместного проекта'
        //     ]);
        // }

        // Проверяем, не оставлял ли уже отзыв
        // $existingReview = Review::where('author_id', Auth::id())
        //     ->where('freelancer_id', $freelancer->id)
        //     ->exists();

        // if ($existingReview) {
        //     return back()->withErrors([
        //         'error' => 'Вы уже оставляли отзыв этому пользователю'
        //     ]);
        // }

        // Создаем отзыв
        $review = Review::create([
            // 'project_id' => $validated['project_id'],
            'author_id' => Auth::id(),
            'freelancer_id' => $freelancer->id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
            'type' => 'client_to_freelancer',
            'is_approved' => true // Можно установить false если нужна модерация
        ]);

        // Обновляем рейтинг фрилансера
        $this->updateUserRating($freelancer->id);

        return redirect()->back()->with('flash', [
            'message' => 'Отзыв успешно добавлен!',
            'type' => 'success'
        ]);
    }

    /**
     * Обновить рейтинг пользователя
     */
    private function updateUserRating($userId)
    {
        $averageRating = Review::where('freelancer_id', $userId)
            ->where('is_approved', true)
            ->avg('rating');

        User::where('id', $userId)->update([
            'rating' => round($averageRating ?? 0, 2)
        ]);
    }

    /**
     * Удалить отзыв
     */
    public function destroyReview($reviewId)
    {
        $review = Review::findOrFail($reviewId);
        $user = Auth::user();

        // Проверяем, что пользователь - автор отзыва или админ
        if ($review->author_id !== $user->id && !$user->is_admin) {
            abort(403, 'У вас нет прав на удаление этого отзыва');
        }

        $targetUserId = $review->target_user_id;
        $review->delete();

        // Обновляем рейтинг
        $this->updateUserRating($targetUserId);

        return redirect()->back()->with('flash', [
            'message' => 'Отзыв удален',
            'type' => 'success'
        ]);
    }
}
