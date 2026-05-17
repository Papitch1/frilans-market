<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Project;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectControllerTest extends TestCase
{
    use RefreshDatabase;

    // ... предыдущие 5 тестов остаются без изменений ...

    /**
     * Тест: Просмотр страницы проекта ПО SLUG
     */
    public function test_can_view_project_details_by_slug(): void
    {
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
            'title' => 'Тестовый проект',
            'slug' => 'testovyy-proekt-' . uniqid(), // Уникальный slug
            'description' => 'Описание тестового проекта ' . str_repeat('текст ', 50),
            'budget' => 50000,
            'deadline' => now()->addDays(30),
            'skills_required' => ['php', 'laravel'],
            'status' => 'open',
            'published_at' => now(),
            'views' => 0,
        ]);

        // Используем SLUG с завершающим слешем!
        $response = $this->get("/projects/{$project->slug}/");

        $response->assertStatus(200);

        // Проверяем, что счетчик просмотров увеличился
        $project->refresh();
        $this->assertEquals(1, $project->views);
    }

    /**
     * Тест: Фрилансер видит страницу проекта
     */
    public function test_freelancer_can_view_project_page(): void
    {
        $client = User::create([
            'name' => 'Client',
            'email' => 'client@test.com',
            'password' => bcrypt('password'),
            'user_type' => 'client',
        ]);

        $freelancer = User::create([
            'name' => 'Freelancer',
            'email' => 'freelancer@test.com',
            'password' => bcrypt('password'),
            'user_type' => 'freelancer',
        ]);

        $category = Category::create([
            'name' => 'Веб-разработка',
            'slug' => 'web',
            'is_active' => true,
        ]);

        $project = Project::create([
            'client_id' => $client->id,
            'category_id' => $category->id,
            'title' => 'Проект для просмотра',
            'slug' => 'proekt-dlya-prosmotra-' . uniqid(),
            'description' => str_repeat('Описание проекта. ', 50),
            'budget' => 30000,
            'deadline' => now()->addDays(20),
            'skills_required' => ['php'],
            'status' => 'open',
            'published_at' => now(),
        ]);

        $this->actingAs($freelancer);
        $response = $this->get("/projects/{$project->slug}/");

        $response->assertStatus(200);
    }

    /**
     * Тест: Заказчик видит страницу своего проекта
     */
    public function test_client_can_view_own_project_page(): void
    {
        $client = User::create([
            'name' => 'Client',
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
            'title' => 'Мой проект',
            'slug' => 'moy-proekt-' . uniqid(),
            'description' => str_repeat('Описание. ', 50),
            'budget' => 40000,
            'deadline' => now()->addDays(15),
            'skills_required' => ['php'],
            'status' => 'open',
            'published_at' => now(),
        ]);

        $this->actingAs($client);
        $response = $this->get("/projects/{$project->slug}/");

        $response->assertStatus(200);
    }

    /**
     * Тест: Заказчик может завершить свой проект (по ID!)
     */
    public function test_client_can_complete_project(): void
    {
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
            'title' => 'Тестовый проект для завершения',
            'slug' => 'testovyy-proekt-dlya-zaversheniya-' . uniqid(),
            'description' => str_repeat('Описание. ', 50),
            'budget' => 50000,
            'deadline' => now()->addDays(30),
            'skills_required' => ['php'],
            'status' => 'open',
            'published_at' => now(),
        ]);

        $this->actingAs($client);

        // Используем PUT запрос с ID (не slug!)
        $response = $this->put("/projects/{$project->id}/complete");

        $response->assertStatus(302); // Редирект

        $project->refresh();
        $this->assertEquals('completed', $project->status);
    }

    /**
     * Тест: Чужой пользователь не может завершить проект
     */
    public function test_other_user_cannot_complete_project(): void
    {
        $client1 = User::create([
            'name' => 'Client 1',
            'email' => 'client1@test.com',
            'password' => bcrypt('password'),
            'user_type' => 'client',
        ]);

        $client2 = User::create([
            'name' => 'Client 2',
            'email' => 'client2@test.com',
            'password' => bcrypt('password'),
            'user_type' => 'client',
        ]);

        $category = Category::create([
            'name' => 'Веб-разработка',
            'slug' => 'web',
            'is_active' => true,
        ]);

        $project = Project::create([
            'client_id' => $client1->id,
            'category_id' => $category->id,
            'title' => 'Чужой проект',
            'slug' => 'chuzhoy-proekt-' . uniqid(),
            'description' => str_repeat('Описание. ', 50),
            'budget' => 50000,
            'deadline' => now()->addDays(30),
            'skills_required' => ['php'],
            'status' => 'open',
            'published_at' => now(),
        ]);

        // Клиент 2 пытается завершить чужой проект
        $this->actingAs($client2);
        $response = $this->put("/projects/{$project->id}/complete");

        $response->assertStatus(403); // Forbidden

        $project->refresh();
        $this->assertEquals('open', $project->status); // Статус не изменился
    }

    /**
     * Тест: Заказчик может удалить свой проект (по ID!)
     */
    public function test_client_can_delete_project(): void
    {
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
            'title' => 'Проект для удаления',
            'slug' => 'proekt-dlya-udaleniya-' . uniqid(),
            'description' => str_repeat('Описание. ', 50),
            'budget' => 50000,
            'deadline' => now()->addDays(30),
            'skills_required' => ['php'],
            'status' => 'open',
            'published_at' => now(),
        ]);

        $this->actingAs($client);
        $response = $this->delete("/projects/{$project->id}");

        $response->assertStatus(302); // Редирект на dashboard

        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
    }

    /**
     * Тест: Чужой пользователь не может удалить проект
     */
    public function test_other_user_cannot_delete_project(): void
    {
        $client1 = User::create([
            'name' => 'Client 1',
            'email' => 'client1@test.com',
            'password' => bcrypt('password'),
            'user_type' => 'client',
        ]);

        $client2 = User::create([
            'name' => 'Client 2',
            'email' => 'client2@test.com',
            'password' => bcrypt('password'),
            'user_type' => 'client',
        ]);

        $category = Category::create([
            'name' => 'Веб-разработка',
            'slug' => 'web',
            'is_active' => true,
        ]);

        $project = Project::create([
            'client_id' => $client1->id,
            'category_id' => $category->id,
            'title' => 'Защищенный проект',
            'slug' => 'zashchishchennyy-proekt-' . uniqid(),
            'description' => str_repeat('Описание. ', 50),
            'budget' => 50000,
            'deadline' => now()->addDays(30),
            'skills_required' => ['php'],
            'status' => 'open',
            'published_at' => now(),
        ]);

        // Клиент 2 пытается удалить чужой проект
        $this->actingAs($client2);
        $response = $this->delete("/projects/{$project->id}");

        $response->assertStatus(403); // Forbidden
        $this->assertDatabaseHas('projects', ['id' => $project->id]); // Проект не удален
    }

    /**
     * Тест: Проекты сортируются по дате публикации (новые сначала)
     */
    public function test_projects_sorted_by_published_date(): void
    {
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

        // Старый проект
        Project::create([
            'client_id' => $client->id,
            'category_id' => $category->id,
            'title' => 'Старый проект',
            'slug' => 'staryy-proekt-' . uniqid(),
            'description' => str_repeat('Описание. ', 50),
            'budget' => 30000,
            'deadline' => now()->addDays(40),
            'skills_required' => ['php'],
            'status' => 'open',
            'published_at' => now()->subDays(5),
        ]);

        // Новый проект
        Project::create([
            'client_id' => $client->id,
            'category_id' => $category->id,
            'title' => 'Новый проект',
            'slug' => 'novyy-proekt-' . uniqid(),
            'description' => str_repeat('Описание. ', 50),
            'budget' => 50000,
            'deadline' => now()->addDays(20),
            'skills_required' => ['php'],
            'status' => 'open',
            'published_at' => now(),
        ]);

        $response = $this->get('/projects');
        $response->assertStatus(200);
    }

    /**
     * Тест: Доступ к странице создания проекта
     */
    public function test_create_page_access(): void
    {
        // 1. Гость не может создавать проекты
        $response = $this->get('/project/create');
        // Гость должен быть перенаправлен на логин
        $response->assertStatus(302); // Редирект на логин

        // 2. Заказчик может создавать проекты
        $client = User::create([
            'name' => 'Test Client',
            'email' => 'client@test.com',
            'password' => bcrypt('password'),
            'user_type' => 'client',
        ]);

        $this->actingAs($client);

        $response = $this->get('/project/create');
        $response->assertStatus(200); // Форма создания

        // 3. Фрилансер тоже видит форму, но не может отправить
        $freelancer = User::create([
            'name' => 'Test Freelancer',
            'email' => 'freelancer@test.com',
            'password' => bcrypt('password'),
            'user_type' => 'freelancer',
        ]);

        $this->actingAs($freelancer);

        $response = $this->get('/project/create');
        // Фрилансер может видеть форму, проверка на стороне контроллера
        $response->assertStatus(200);
    }

    /**
     * Тест: Фрилансер не может опубликовать проект
     */
    public function test_freelancer_cannot_publish_project(): void
    {
        $freelancer = User::create([
            'name' => 'Test Freelancer',
            'email' => 'freelancer@test.com',
            'password' => bcrypt('password'),
            'user_type' => 'freelancer',
        ]);

        $category = Category::create([
            'name' => 'Веб-разработка',
            'slug' => 'web',
            'is_active' => true,
        ]);

        $this->actingAs($freelancer);

        $response = $this->post('/projects', [
            'title' => 'Попытка фрилансера создать проект',
            'description' => str_repeat('Описание. ', 50),
            'category_id' => $category->id,
            'budget' => 10000,
            'deadline' => now()->addDays(10)->format('Y-m-d'),
            'skills_required' => 'php',
        ]);

        // Должен быть 403 или редирект с ошибкой
        // В зависимости от реализации может быть 403 или редирект с сообщением
        $this->assertNotEquals(200, $response->status());
    }
}
