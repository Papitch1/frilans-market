<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
// use Illuminate\Support\Str;

class ProjectController extends Controller
{
    /**
     * Отображает список проектов
     */
    public function index(Request $request)
    {
        $query = Project::with(['client', 'category'])
            ->where('status', 'open')
            ->whereNotNull('published_at')
            ->latest('published_at');

        // Применяем фильтры если есть
        if ($request->has('category') && $request->category) {
            $query->where('category_id', $request->category);
        }

        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', "%{$request->search}%")
                  ->orWhere('description', 'like', "%{$request->search}%");
            });
        }

        $projects = $query->paginate(12);

        return Inertia::render('Projects/Index', [
            'projects' => $projects,
            'categories' => Category::all(),
            'filters' => $request->only(['search', 'category']),
            'background' => [
                'image' => '/images/projects-bg.jpg',
                'overlay' => 'linear-gradient(rgba(255, 107, 53, 0.9), rgba(255, 142, 83, 0.9))'
            ]
        ]);
    }

    /**
     * Показывает форму создания проекта
     */
    public function create()
    {

        return Inertia::render('Projects/Create', [
            'categories' => Category::where('is_active', true)->get(),
            'background' => [
                'image' => '/images/create-bg.jpg',
                'overlay' => 'linear-gradient(rgba(255, 107, 53, 0.9), rgba(255, 142, 83, 0.9))'
            ]
        ]);
    }

    /**
     * Сохраняет новый проект
     */
    public function store(Request $request)
    {
        // Валидация данных
        $validated = $request->validate([
            'title' => 'required|string|max:255|min:10',
            'description' => 'required|string|min:100|max:5000',
            'category_id' => 'required|exists:categories,id',
            'budget' => 'required|numeric|min:1000|max:1000000',
            'deadline' => 'required|date|after:today|before:+1 year',
            'skills_required' => 'required|string|max:500',
            'status' => 'sometimes|in:open,draft'
        ]);

        try {
            // Создаем проект
            $project = Project::create([
                'client_id' => Auth::id(),
                'category_id' => $validated['category_id'],
                'title' => $validated['title'],
                'slug' => \Str::slug($validated['title']) . '-' . uniqid(),
                'description' => $validated['description'],
                'budget' => $validated['budget'],
                'deadline' => $validated['deadline'],
                'skills_required' => array_map('trim', explode(',', $validated['skills_required'])),
                'status' => $validated['status'] ?? 'open',
                'published_at' => ($validated['status'] ?? 'open') === 'open' ? now() : null,
            ]);

            if ($project->status === 'open') {
                return redirect()->route('projects.show', $project)
                    ->with('message', ' Проект успешно опубликован! Теперь фрилансеры могут подавать заявки.');
            } else {
                return redirect()->route('dashboard')
                    ->with('message', ' Черновик проекта сохранен. Вы можете опубликовать его позже.');
            }

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', ' Ошибка при создании проекта: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Отображает страницу проекта
     */
    public function show(Project $project)
    {
        // Загружаем связанные данные
        $project->load(['client', 'category', 'bids.freelancer']);

        // Увеличиваем счетчик просмотров
        $project->increment('views');

        // Проверяем, может ли пользователь подать заявку
        $canApply = Auth::check() && Auth::user()->isFreelancer();
        $hasApplied = Auth::check() ? $project->bids->contains('freelancer_id', Auth::id()) : false;

        $acceptedBid = $project->bids()
        ->with('freelancer')
        ->where('status', 'accepted')
        ->first();

        $hasAcceptedBid = $acceptedBid !== null;
        $acceptedBidId = $acceptedBid?->id;

        return Inertia::render('Projects/Show', [
            'project' => $project,
            'canApply' => $canApply,
            'hasApplied' => $hasApplied,
            'acceptedBid' => $acceptedBid,
            'hasAcceptedBid' => $hasAcceptedBid,
            'acceptedBidId' => $acceptedBidId,
            'background' => [
                'image' => '/images/project-bg.jpg',
                'overlay' => 'linear-gradient(rgba(255, 107, 53, 0.9), rgba(255, 142, 83, 0.9))'
            ]
        ]);
    }

    /**
 * Завершить проект
 */
public function complete(Project $project)
{
    // Проверяем, что пользователь является владельцем проекта
    if ($project->client_id !== auth()->id()) {
        abort(403);
    }

    $project->update([
        'status' => 'completed',
        'completed_at' => now()
    ]);

    return redirect()->back()->with('message', 'Проект успешно завершен!');
}

/**
 * Удалить проект
 */
public function destroy(Project $project)
{
    // Проверяем, что пользователь является владельцем проекта
    if ($project->client_id !== auth()->id()) {
        abort(403);
    }


    $project->delete();

    return redirect()->route('dashboard')->with('message', 'Проект успешно удален!');
}


}
