<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Получаем заказчиков и категории
        $clients = User::where('user_type', 'client')->get();
        $categories = Category::all();

        $projects = [
            [
                'title' => 'Разработка корпоративного сайта',
                'description' => 'Нужно создать современный корпоративный сайт для IT компании. Требуется адаптивный дизайн, административная панель для управления контентом, интеграция с CRM системой.',
                'budget' => 50000,
                'deadline' => now()->addDays(30),
                'skills_required' => ['PHP', 'Laravel', 'Vue.js', 'MySQL', 'Bootstrap']
            ],
            [
                'title' => 'Дизайн логотипа для стартапа',
                'description' => 'Ищем дизайнера для создания уникального логотипа для технологического стартапа. Стиль - минимализм, современность. Цветовая палитра: синий, белый, акцентные цвета.',
                'budget' => 15000,
                'deadline' => now()->addDays(14),
                'skills_required' => ['Adobe Illustrator', 'Figma', 'Графический дизайн', 'Брендинг']
            ],
            [
                'title' => 'SEO продвижение интернет-магазина',
                'description' => 'Требуется специалист по SEO для продвижения интернет-магазина электроники. Необходимо: аудит сайта, составление семантического ядра, техническая оптимизация, ссылочное продвижение.',
                'budget' => 35000,
                'deadline' => now()->addDays(60),
                'skills_required' => ['SEO', 'Аналитика', 'Копирайтинг', 'Google Analytics']
            ],
            [
                'title' => 'Написание статей для блога',
                'description' => 'Ищем копирайтера для написания серии статей на тему цифрового маркетинга. Требуется: глубокая проработка тем, уникальность текстов, SEO-оптимизация.',
                'budget' => 20000,
                'deadline' => now()->addDays(21),
                'skills_required' => ['Копирайтинг', 'SEO', 'Маркетинг', 'Грамматика']
            ],
            [
                'title' => 'Разработка мобильного приложения',
                'description' => 'Создание кроссплатформенного мобильного приложения для доставки еды. Функционал: каталог ресторанов, корзина, онлайн-оплата, трекинг заказов.',
                'budget' => 120000,
                'deadline' => now()->addDays(90),
                'skills_required' => ['React Native', 'Firebase', 'Redux', 'API Integration']
            ],
            [
                'title' => 'Создание интернет-магазина на WordPress',
                'description' => 'Разработка интернет-магазина для продажи handmade товаров. Требуется: установка WordPress, настройка WooCommerce, интеграция платежной системы.',
                'budget' => 40000,
                'deadline' => now()->addDays(45),
                'skills_required' => ['WordPress', 'WooCommerce', 'PHP', 'CSS']
            ],
            [
                'title' => 'UI/UX дизайн мобильного приложения',
                'description' => 'Создание современного UI/UX дизайна для фитнес-приложения. Необходимо разработать прототипы, визуальный дизайн и адаптивную верстку.',
                'budget' => 60000,
                'deadline' => now()->addDays(35),
                'skills_required' => ['Figma', 'UI/UX Design', 'Prototyping', 'Mobile Design']
            ],
            [
                'title' => 'Разработка API для SaaS платформы',
                'description' => 'Создание RESTful API для SaaS платформы управления проектами. Требуется: архитектура API, документация, безопасность, тестирование.',
                'budget' => 80000,
                'deadline' => now()->addDays(50),
                'skills_required' => ['Node.js', 'Express', 'MongoDB', 'REST API']
            ]
        ];

        foreach ($projects as $projectData) {
            Project::create([
                'title' => $projectData['title'],
                'slug' => Str::slug($projectData['title']) . '-' . Str::random(6),
                'description' => $projectData['description'],
                'budget' => $projectData['budget'],
                'deadline' => $projectData['deadline'],
                'skills_required' => json_encode($projectData['skills_required']),
                'client_id' => $clients->random()->id,
                'category_id' => $categories->random()->id,
                'status' => 'open',
                'published_at' => now(),
                'bids_count' => rand(0, 15),
                'views' => rand(0, 200)
            ]);
        }


        // Создаем несколько черновиков
        Project::create([
            'title' => 'Разработка образовательной платформы',
            'slug' => Str::slug('Разработка образовательной платформы') . '-' . Str::random(6),
            'description' => 'Планируем создать образовательную платформу для онлайн-курсов. Нужна помощь в планировании и оценке.',
            'budget' => 150000,
            'deadline' => now()->addDays(60),
            'skills_required' => json_encode(['Laravel', 'Vue.js', 'MySQL', 'Video Streaming']),
            'client_id' => $clients->random()->id,
            'category_id' => $categories->random()->id,
            'status' => 'draft',
            'published_at' => null
        ]);

    }


}
