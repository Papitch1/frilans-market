<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use App\Models\User;
use App\Models\Project;
use App\Models\Bid;
use App\Models\Category;
use App\Models\Review;
use Illuminate\Support\Facades\DB;

class SiteStatisticsExport implements FromCollection, WithHeadings, WithMapping
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        // Собираем статистику
        $stats = [
            [
                'Показатель' => 'Всего пользователей',
                'Значение' => User::count(),
            ],
            [
                'Показатель' => 'Клиенты',
                'Значение' => User::where('user_type', 'client')->count(),
            ],
            [
                'Показатель' => 'Фрилансеры',
                'Значение' => User::where('user_type', 'freelancer')->count(),
            ],
            [
                'Показатель' => 'Администраторы',
                'Значение' => User::where('user_type', 'admin')->count(),
            ],
            [
                'Показатель' => 'Всего проектов',
                'Значение' => Project::count(),
            ],
            [
                'Показатель' => 'Открытые проекты',
                'Значение' => Project::where('status', 'open')->count(),
            ],
            [
                'Показатель' => 'Проекты в работе',
                'Значение' => Project::where('status', 'in_progress')->count(),
            ],
            [
                'Показатель' => 'Завершенные проекты',
                'Значение' => Project::where('status', 'completed')->count(),
            ],
            [
                'Показатель' => 'Всего заявок',
                'Значение' => Bid::count(),
            ],
            [
                'Показатель' => 'Принятые заявки',
                'Значение' => Bid::where('status', 'accepted')->count(),
            ],
            [
                'Показатель' => 'Общая сумма заявок',
                'Значение' => Bid::where('status', 'accepted')->sum('amount'),
            ],
            [
                'Показатель' => 'Средняя сумма заявки',
                'Значение' => Bid::where('status', 'accepted')->avg('amount') ?? 0,
            ],
            [
                'Показатель' => 'Всего отзывов',
                'Значение' => Review::count(),
            ],

        ];

        return collect($stats);
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'Показатель',
            'Значение',
        ];
    }

    /**
     * @param mixed $row
     * @return array
     */
    public function map($row): array
    {
        return [
            $row['Показатель'],
            $row['Значение'],
        ];
    }
}
