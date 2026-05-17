<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Project;
use App\Models\Review;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    /**
     * Отображает список фрилансеров
     */
    public function index()
    {
        $freelancers = User::withCount(['bids', 'reviews'])
            ->where('user_type', 'freelancer')
            ->whereHas('bids') // Только те, у кого есть заявки
            ->orderBy('rating', 'desc')
            ->paginate(12);

        return Inertia::render('Freelancers/Index'  , [
            'freelancers' => $freelancers,
            'background' => [
            'image' => '/images/freelancers-bg.jpg',
            'overlay' => 'linear-gradient(rgba(255, 107, 53, 0.9), rgba(255, 142, 83, 0.9))'
            ]
        ]);
    }

    /**
     * Отображает профиль фрилансера
     */
    public function show(User $user)
    {
        // Загружаем связанные данные
        $user->loadCount(['bids', 'reviews']);

        $reviews = Review::with('client')
            ->where('freelancer_id', $user->id)
            ->where('is_approved', true)
            ->latest()
            ->paginate(10);

        $completedProjects = Project::whereHas('bids', function($query) use ($user) {
            $query->where('freelancer_id', $user->id)
                  ->where('status', 'accepted');
        })->where('status', 'completed')->count();

        return Inertia::render('Freelancers/Show', [
            'freelancer' => $user,
            'reviews' => $reviews,
            'stats' => [
                'completedProjects' => $completedProjects,
                'successRate' => $user->bids_count > 0 ?
                    round(($user->bids()->where('status', 'accepted')->count() / $user->bids_count) * 100) : 0
            ],
            'background' => [
                'image' => '/images/freelancer-bg.jpg',
                'overlay' => 'linear-gradient(rgba(255, 107, 53, 0.9), rgba(255, 142, 83, 0.9))'
            ]
        ]);

        $skillsDisplay = $user->skills ? json_decode($user->skills, true) : [];
        $bioShort = $user->bio ? substr($user->bio, 0, 100) . '...' : null;

        // Добавляем дополнительные данные для фрилансера
        $userData = array_merge($user->toArray(), [
            'skills_display' => $skillsDisplay,
            'bio_short' => $bioShort,
            'is_online' => $this->checkIfOnline($user->id), // Метод проверки онлайн статуса
            'joined_at' => $user->created_at->format('Y'),
            'is_verified' => true, // Можно добавить поле в базу
        ]);

        return Inertia::render('Freelancers/Show', [
            'freelancer' => $userData,
        ]);
    }


    private function checkIfOnline($userId)
{
    // Простая проверка - пользователь был активен в последние 5 минут
    return \Cache::has('user-is-online-' . $userId);
}

    /**
     * Редактирование профиля пользователя
     */
    public function edit()
    {
        $user = auth()->user();

        return Inertia::render('Profile/Edit', [
            'user' => $user,
            'background' => [
                'image' => '/images/profile-bg.jpg',
                'overlay' => 'linear-gradient(rgba(255, 107, 53, 0.9), rgba(255, 142, 83, 0.9))'
            ]
        ]);
    }

    /**
     * Обновление профиля пользователя
     */
    public function update(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'telegram_username' => 'nullable', 'string', 'max:255', 'regex:/^[a-zA-Z0-9_]{5,}$/',
            'address' => 'nullable|string|max:500',
            'bio' => 'nullable|string|max:1000',
            'skills' => 'nullable|string'
        ]);

        $user->update([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'telegram_username' => $validated['telegram_username'],
            'address' => $validated['address'],
            'bio' => $validated['bio'],
            'skills' => $validated['skills'] ? json_encode(explode(',', $validated['skills'])) : null
        ]);

        return redirect()->route('profile.edit')->with('message', 'Профиль успешно обновлен!');
    }

    /**
     * Загрузка аватара
     */
    public function uploadAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|max:2048'
        ]);

        $user = auth()->user();

        // Удаляем старый аватар
        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        // Сохраняем новый
        $path = $request->file('avatar')->store('avatars', 'public');

        $user->update(['avatar' => $path]);

        return response()->json([
            'avatar_url' => Storage::url($path)
        ]);
    }

    /**
     * API метод для получения навыков
     */
    public function getSkills()
    {
        $skills = User::whereNotNull('skills')
            ->get()
            ->pluck('skills')
            ->flatten()
            ->unique()
            ->values();

        return response()->json($skills);
    }

    /**
     * Профиль фрилансера (специальная страница)
     */
    public function freelancerProfile()
    {
        $user = auth()->user();

        if (!$user->isFreelancer()) {
            abort(403);
        }

        $stats = [
            'totalBids' => $user->bids()->count(),
            'acceptedBids' => $user->bids()->where('status', 'accepted')->count(),
            'completedProjects' => Project::whereHas('bids', function($query) use ($user) {
                $query->where('freelancer_id', $user->id)
                      ->where('status', 'accepted');
            })->where('status', 'completed')->count(),
            'averageRating' => $user->reviews()->avg('rating') ?? 0
        ];

        return Inertia::render('Freelancers/Profile', [
            'user' => $user,
            'stats' => $stats
        ]);
    }

    /**
     * Админка: список пользователей
     */
    public function adminIndex()
    {
        $users = User::withCount(['projects', 'bids', 'reviews'])
            ->latest()
            ->paginate(20);

        return Inertia::render('Admin/Users/Index', [
            'users' => $users
        ]);
    }

    /**
     * Админка: блокировка пользователя
     */
    public function ban(User $user)
    {
        // Здесь можно добавить логику блокировки
        // Например, добавить поле banned_at в таблицу users

        return redirect()->back()->with('message', 'Пользователь заблокирован!');
    }

    /**
     * Админка: разблокировка пользователя
     */
    public function unban(User $user)
    {
        // Разблокировка пользователя

        return redirect()->back()->with('message', 'Пользователь разблокирован!');
    }
}
