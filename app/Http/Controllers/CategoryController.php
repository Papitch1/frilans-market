<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CategoryController extends Controller
{
    /**
     * Отображает список категорий
     */
    public function index()
    {
        $categories = Category::withCount('projects')
            ->where('is_active', true)
            ->orderBy('order')
            ->get();

        return Inertia::render('Categories/Index', [
            'categories' => $categories,
            'background' => [
                'image' => '/images/categories-bg.jpg',
                'overlay' => 'linear-gradient(rgba(255, 107, 53, 0.9), rgba(255, 142, 83, 0.9))'
            ]
        ]);
    }

    /**
     * Отображает проекты в конкретной категории
     */
    public function show(Category $category)
    {
        $projects = Project::with(['client', 'category'])
            ->where('category_id', $category->id)
            ->where('status', 'open')
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->paginate(12);

        return Inertia::render('Categories/Show', [
            'category' => $category,
            'projects' => $projects,
            'background' => [
                'image' => '/images/category-bg.jpg',
                'overlay' => 'linear-gradient(rgba(255, 107, 53, 0.9), rgba(255, 142, 83, 0.9))'
            ]
        ]);
    }

    /**
     * API метод для получения категорий
     */
    public function apiIndex()
    {
        $categories = Category::where('is_active', true)
            ->orderBy('order')
            ->get(['id', 'name', 'slug', 'icon']);

        return response()->json($categories);
    }

    /**
     * Админка: список категорий
     */
    public function adminIndex()
    {
        // Этот метод требует middleware 'admin'
        $categories = Category::withCount('projects')
            ->orderBy('order')
            ->get();

        return Inertia::render('Admin/Categories/Index', [
            'categories' => $categories
        ]);
    }

    /**
     * Админка: создание категории
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories',
            'description' => 'nullable|string',
            'icon' => 'nullable|string',
            'order' => 'integer|min:0'
        ]);

        $category = Category::create([
            'name' => $validated['name'],
            'slug' => \Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
            'icon' => $validated['icon'] ?? '📁',
            'order' => $validated['order'] ?? 0
        ]);

        return redirect()->back()->with('message', 'Категория успешно создана!');
    }

    /**
     * Админка: обновление категории
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string',
            'icon' => 'nullable|string',
            'order' => 'integer|min:0',
            'is_active' => 'boolean'
        ]);

        $category->update($validated);

        return redirect()->back()->with('message', 'Категория успешно обновлена!');
    }

    /**
     * Админка: удаление категории
     */
    public function destroy(Category $category)
    {
        // Проверяем, есть ли проекты в категории
        if ($category->projects()->exists()) {
            return redirect()->back()->with('error', 'Нельзя удалить категорию с проектами!');
        }

        $category->delete();

        return redirect()->back()->with('message', 'Категория успешно удалена!');
    }

    public function create()
    {
        return 1234;
    }
}
