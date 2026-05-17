<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Project;
use App\Models\User;
use Inertia\Inertia;

class HomeController extends Controller
{
    /**
     * Отображает главную страницу
     */
    public function index()
    {
        return Inertia::render('Home', [
            'stats' => [
                'totalProjects' => Project::count(),
                'totalFreelancers' => User::where('user_type', 'freelancer')->count(),
                'totalClients' => User::where('user_type', 'client')->count(),
                'successRate' => 99,
            ],
            'categories' => Category::where('is_active', true)->get(),
            'background' => [
                'image' => '/images/collab-bg.jpg',
                'overlay' => 'linear-gradient(rgba(255, 107, 53, 0.8), rgba(255, 142, 83, 0.8))'
            ]
        ]);
    }
}
