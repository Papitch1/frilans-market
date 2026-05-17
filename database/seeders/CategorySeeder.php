<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Веб-разработка',
                'slug' => 'web-development',
                'description' => 'Создание веб-сайтов и приложений',
                'icon' => '💻',
                'order' => 1
            ],
            [
                'name' => 'Дизайн',
                'slug' => 'design',
                'description' => 'Графический и UI/UX дизайн',
                'icon' => '🎨',
                'order' => 2
            ],
            [
                'name' => 'Маркетинг',
                'slug' => 'marketing',
                'description' => 'Продвижение и реклама',
                'icon' => '📈',
                'order' => 3
            ],
            [
                'name' => 'Копирайтинг',
                'slug' => 'copywriting',
                'description' => 'Написание текстов и контента',
                'icon' => '✍️',
                'order' => 4
            ],
            [
                'name' => 'Видеомонтаж',
                'slug' => 'video-editing',
                'description' => 'Создание и редактирование видео',
                'icon' => '🎬',
                'order' => 5
            ],
            [
                'name' => 'Аудио',
                'slug' => 'audio',
                'description' => 'Озвучка и звуковое оформление',
                'icon' => '🎵',
                'order' => 6
            ],
            [
                'name' => 'Консультации',
                'slug' => 'consulting',
                'description' => 'Профессиональные консультации',
                'icon' => '💼',
                'order' => 7
            ],
            [
                'name' => 'Мобильные приложения',
                'slug' => 'mobile-apps',
                'description' => 'Разработка мобильных приложений',
                'icon' => '📱',
                'order' => 8
            ]
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
