<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index()
    {
        $favorites = Auth::user()->favorites()->paginate(12);

        return inertia('Favorites/Index', [
            'favorites' => $favorites
        ]);
    }

    public function toggle(Project $project)
    {
        $user = Auth::user();

        if ($user->favorites()->where('project_id', $project->id)->exists()) {
            $user->favorites()->detach($project->id);
            $isFavorite = false;
        } else {
            $user->favorites()->attach($project->id);
            $isFavorite = true;
        }

        if (request()->wantsJson()) {
            return response()->json(['is_favorite' => $isFavorite]);
        }

        return back()->with('message', $isFavorite ? 'Добавлено в избранное' : 'Удалено из избранного');
    }
}

