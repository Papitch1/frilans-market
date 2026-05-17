<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Bid;
use Inertia\Inertia;

class DashboardController extends Controller
{
    /**
     * Отображает личный кабинет пользователя
     */
    public function index()
    {
        $user = auth()->user();

        // Проверяем авторизацию
        if (!$user) {
            return redirect()->route('login');
        }

        // Установите дефолтную роль если не установлена
        if (!$user->user_type) {
            $user->user_type = 'client';
            $user->is_client = true;
            $user->save();
        }

        // Статистика пользователя
        $userStats = [
            'totalProjects' => 0,
            'activeProjects' => 0,
            'completedProjects' => 0,
            'totalBids' => 0,
            'acceptedBids' => 0
        ];

        // Определяем тип пользователя
        $isClient = $user->isClient();

        if ($isClient) {
            // Данные для заказчика
            $projects = Project::with(['category', 'bids'])
                ->where('client_id', $user->id)
                ->latest()
                ->limit(10) // Ограничим для производительности
                ->get();

            $userStats['totalProjects'] = $projects->count();
            $userStats['activeProjects'] = $projects->where('status', 'open')->count();
            $userStats['completedProjects'] = $projects->where('status', 'completed')->count();

            $bids = [];
        } else {
            // Данные для фрилансера
            $projects = [];
            $bids = Bid::with(['project.client', 'project.category'])
                ->where('freelancer_id', $user->id)
                ->latest()
                ->limit(10)
                ->get();

            $userStats['totalBids'] = $bids->count();
            $userStats['acceptedBids'] = $bids->where('status', 'accepted')->count();
        }

        // Добавляем данные пользователя в ответ
        $userData = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'user_type' => $user->user_type,
            'is_client' => $user->is_client ?? false,
            'avatar' => $user->avatar,
            'github_username' => $user->github_username, // Добавьте GitHub данные
        ];


        return Inertia::render('Dashboard', [
            'user' => $userData, // Явно передаем данные пользователя
            'projects' => $projects,
            'bids' => $bids,
            'userStats' => $userStats,
            'isClient' => $isClient,
            'background' => [
            'image' => '/images/dashboard-bg.jpg',
            'overlay' => 'linear-gradient(rgba(255, 107, 53, 0.9), rgba(255, 142, 83, 0.9))'
            ]
        ]);
    }
}
