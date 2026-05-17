<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Project;
use App\Models\Bid;
use App\Models\Category;
use App\Models\Review;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SiteStatisticsExport;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Главная страница админ-панели
     */
    public function dashboard()
    {
        if (auth()->user()->user_type !== 'admin') {
            abort(403, 'Доступ запрещен');
        }

        $stats = [
            'users' => [
                'total' => User::count(),
                'clients' => User::where('user_type', 'client')->count(),
                'freelancers' => User::where('user_type', 'freelancer')->count(),
                'admins' => User::where('user_type', 'admin')->count(),
                'new_today' => User::whereDate('created_at', today())->count(),
                'new_week' => User::where('created_at', '>=', now()->subWeek())->count(),
            ],
            'projects' => [
                'total' => Project::count(),
                'open' => Project::where('status', 'open')->count(),
                'in_progress' => Project::where('status', 'in_progress')->count(),
                'completed' => Project::where('status', 'completed')->count(),
                'new_today' => Project::whereDate('created_at', today())->count(),
            ],
            'bids' => [
                'total' => Bid::count(),
                'pending' => Bid::where('status', 'pending')->count(),
                'accepted' => Bid::where('status', 'accepted')->count(),
                'rejected' => Bid::where('status', 'rejected')->count(),
                'new_today' => Bid::whereDate('created_at', today())->count(),
            ],
            'revenue' => [
                'total' => Bid::where('status', 'accepted')->sum('amount'),
                'average' => Bid::where('status', 'accepted')->avg('amount') ?? 0,
                'today' => Bid::where('status', 'accepted')
                    ->whereDate('created_at', today())
                    ->sum('amount'),
            ],
        ];

        // Статистика посещений
        $visits = DB::table('sessions')
        ->select(DB::raw('DATE(FROM_UNIXTIME(last_activity)) as date'), DB::raw('COUNT(DISTINCT user_id) as count'))
        ->where('last_activity', '>=', now()->subDays(30)->timestamp)
        ->groupBy('date')
        ->orderBy('date')
         ->get();

        // Последние проекты
        $recentProjects = Project::with(['client', 'category'])
            ->latest()
            ->take(10)
            ->get();

        // Последние пользователи
        $recentUsers = User::latest()
            ->take(10)
            ->get();

        // Популярные категории
        $popularCategories = Category::withCount('projects')
            ->orderBy('projects_count', 'desc')
            ->take(5)
            ->get();

        return Inertia::render('Admin/Dashboard', [
            'stats' => $stats,
            'recentProjects' => $recentProjects,
            'recentUsers' => $recentUsers,
            'popularCategories' => $popularCategories,
            'visits' => $visits,
        ]);
    }

    /**
     * Страница управления пользователями
     */
    public function users(Request $request)
    {
        if (auth()->user()->user_type !== 'admin') {
            abort(403, 'Доступ запрещен');
        }

        $query = User::withCount(['projects', 'bids', 'reviews'])
            ->latest();

        // Фильтрация
        if ($request->has('type')) {
            $query->where('user_type', $request->type);
        }

        if ($request->has('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%");
            });
        }

        $users = $query->paginate(20);

        return Inertia::render('Admin/Users/Index', [
            'users' => $users,
            'filters' => $request->only(['search', 'type']),
        ]);
    }

    public function updateUserStatus(User $user, Request $request){
        $user->update(
            [
                'user_type'=>$request->user_type
            ]
        );

        return redirect()->back();
    }

    /**
     * Страница управления проектами
     */
    public function projects(Request $request)
    {
        if (auth()->user()->user_type !== 'admin') {
            abort(403, 'Доступ запрещен');
        }

        $query = Project::with(['client', 'category', 'bids'])
            ->latest();

        // Фильтрация
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('search')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', "%{$request->search}%")
                  ->orWhere('description', 'like', "%{$request->search}%");
            });
        }

        $projects = $query->paginate(20);

        return Inertia::render('Admin/Projects/Index', [
            'projects' => $projects,
            'filters' => $request->only(['search', 'status']),
        ]);
    }

    /**
     * Блокировка/разблокировка пользователя
     */
    public function toggleUserStatus(User $user)
    {
        if (auth()->user()->user_type !== 'admin') {
            abort(403, 'Доступ запрещен');
        }

        // Если у вас есть поле banned_at или is_banned
        // $user->update(['is_banned' => !$user->is_banned]);

        // Вместо этого показываем сообщение
        return redirect()->back()->with('message', 'Функция блокировки будет реализована в следующем обновлении');
    }

    /**
     * Удаление пользователя
     */
    public function deleteUser(User $user)
    {
        if (auth()->user()->user_type !== 'admin') {
            abort(403, 'Доступ запрещен');
        }

        // Нельзя удалить самого себя
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'Вы не можете удалить свой собственный аккаунт!');
        }

        // Удаляем аватар если есть
        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }

        // Удаляем пользователя (каскадно удалятся все связанные записи)
        $user->delete();

        return redirect()->back()->with('message', 'Пользователь успешно удален!');
    }

    /**
     * Удаление проекта
     */
    public function deleteProject(Project $project)
    {
        if (auth()->user()->user_type !== 'admin') {
            abort(403, 'Доступ запрещен');
        }


        $project->delete();

        return redirect()->back()->with('message', 'Проект успешно удален!');
    }

    /**
     * Экспорт статистики в Excel
     */
    public function exportStats()
    {
        if (auth()->user()->user_type !== 'admin') {
            abort(403, 'Доступ запрещен');
        }

        return Excel::download(new \App\Exports\SiteStatisticsExport(), 'site-statistics-' . now()->format('Y-m-d') . '.xlsx');
    }


}
