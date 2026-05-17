<?php

namespace App\Http\Controllers;

use App\Models\Bid;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BidController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $validated = $request->validate([
            'proposal' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'delivery_time' => 'required|integer|min:1',
        ]);
        

        Bid::create([
            'project_id' => $project->id,
            'freelancer_id' => Auth::id(),
            'proposal' => $validated['proposal'],
            'amount' => $validated['amount'],
            'delivery_time' => $validated['delivery_time'],

        ]);

        return redirect()->back()->with('message', 'Заявка успешно отправлена!');
    }

    public function accept(Bid $bid)
    {
        // Проверяем, что текущий пользователь является владельцем проекта
        if ($bid->project->client_id !== auth()->id()) {
            abort(403);
        }

        // Отклоняем все заявки по этому проекту
        Bid::where('project_id', $bid->project_id)
            ->update(['status' => 'rejected']);

        // Принимаем выбранную заявку
        $bid->update(['status' => 'accepted']);

        // Обновляем статус проекта
        $bid->project->update(['status' => 'in_progress']);

        return redirect()->back()->with('message', 'Заявка принята!');
    }
}
