<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Project;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DebugProjectRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_project_routes_debug(): void
    {
        // Создаем тестовые данные
        $client = User::create([
            'name' => 'Test Client',
            'email' => 'client@test.com',
            'password' => bcrypt('password'),
            'user_type' => 'client',
        ]);

        $category = Category::create([
            'name' => 'Веб-разработка',
            'slug' => 'web',
            'is_active' => true,
        ]);

        $project = Project::create([
            'client_id' => $client->id,
            'category_id' => $category->id,
            'title' => 'Debug Project',
            'slug' => 'debug-project',
            'description' => str_repeat('Description. ', 50),
            'budget' => 10000,
            'deadline' => now()->addDays(30),
            'skills_required' => ['php'],
            'status' => 'open',
            'published_at' => now(),
        ]);

        $this->actingAs($client);

        echo "\n=== Отладка маршрутов проекта ===\n";

        $routes = [
            ['method' => 'GET', 'url' => "/projects/{$project->slug}/", 'description' => 'Просмотр по slug'],
            ['method' => 'GET', 'url' => "/projects/{$project->id}", 'description' => 'Просмотр по ID'],
            ['method' => 'PUT', 'url' => "/projects/{$project->slug}/complete", 'description' => 'Завершение по slug (PUT)'],
            ['method' => 'POST', 'url' => "/projects/{$project->slug}/complete", 'description' => 'Завершение по slug (POST)'],
            ['method' => 'PUT', 'url' => "/projects/{$project->id}/complete", 'description' => 'Завершение по ID (PUT)'],
            ['method' => 'POST', 'url' => "/projects/{$project->id}/complete", 'description' => 'Завершение по ID (POST)'],
            ['method' => 'DELETE', 'url' => "/projects/{$project->slug}", 'description' => 'Удаление по slug'],
            ['method' => 'DELETE', 'url' => "/projects/{$project->id}", 'description' => 'Удаление по ID'],
        ];

        foreach ($routes as $route) {
            if ($route['method'] === 'GET') {
                $response = $this->get($route['url']);
            } elseif ($route['method'] === 'PUT') {
                $response = $this->put($route['url']);
            } elseif ($route['method'] === 'POST') {
                $response = $this->post($route['url']);
            } elseif ($route['method'] === 'DELETE') {
                $response = $this->delete($route['url']);
            }

            echo "{$route['method']} {$route['url']} - {$route['description']}: Статус {$response->status()}\n";
        }
    }
}
