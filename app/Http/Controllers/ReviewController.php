<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Project;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ReviewController extends Controller
{
    /**
     * Создание отзыва
     */
    public function store(Request $request, Project $project)
    {
        $validated = $request->validate([
            'comment' => 'required|string|min:10|max:1000',
            'rating' => 'required|integer|min:1|max:5'
        ]);

        // Проверяем, может ли пользователь оставить отзыв
        $user = auth()->user();

        // Определяем тип отзыва и целевого пользователя
        if ($user->id === $project->client_id) {
            // Заказчик оставляет отзыв фрилансеру
            $acceptedBid = $project->bids()->where('status', 'accepted')->first();

            if (!$acceptedBid) {
                return redirect()->back()->with('error', 'Нельзя оставить отзыв - проект не имеет принятой заявки');
            }

            $targetUserId = $acceptedBid->freelancer_id;
            $type = 'client_to_freelancer';
        }

        else {
            // Фрилансер оставляет отзыв заказчику
            $targetUserId = $project->client_id;
            $type = 'freelancer_to_client';
        }

        // Проверяем, не оставлял ли уже пользователь отзыв на этот проект
        $existingReview = Review::where('project_id', $project->id)
            ->where('client_id', $user->id)
            ->first();

        if ($existingReview) {
            return redirect()->back()->with('error', 'Вы уже оставляли отзыв на этот проект');
        }

        // Создаем отзыв
        Review::create([
            'project_id' => $project->id,
            'client_id' => $user->id,
            'freelancer_id' => $targetUserId,
            'comment' => $validated['comment'],
            'rating' => $validated['rating'],
            'type' => $type
        ]);

        // Обновляем рейтинг целевого пользователя
        $this->updateUserRating($targetUserId);

        return redirect()->back()->with('message', 'Отзыв успешно оставлен!');
    }

    /**
     * Обновление отзыва
     */
    public function update(Request $request, Review $review)
    {
        // Проверяем, что пользователь является автором отзыва
        if ($review->author_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'comment' => 'required|string|min:10|max:1000',
            'rating' => 'required|integer|min:1|max:5'
        ]);

        $review->update($validated);

        // Обновляем рейтинг целевого пользователя
        $this->updateUserRating($review->target_user_id);

        return redirect()->back()->with('message', 'Отзыв успешно обновлен!');
    }

    /**
     * Удаление отзыва
     */
    public function destroy(Review $review)
    {
        // Проверяем, что пользователь является автором отзыва или админом
        if ($review->author_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $targetUserId = $review->target_user_id;
        $review->delete();

        // Обновляем рейтинг целевого пользователя
        $this->updateUserRating($targetUserId);

        return redirect()->back()->with('message', 'Отзыв успешно удален!');
    }

    /**
     * Обновление рейтинга пользователя
     */
    private function updateUserRating($userId)
    {
        $averageRating = Review::where('freelancer_id', $userId)
            ->where('is_approved', true)
            ->avg('rating');

        \App\Models\User::where('id', $userId)->update([
            'rating' => round($averageRating, 2)
        ]);
    }

    /**
     * Отзывы пользователя
     */
    public function userReviews()
    {
        $user = auth()->user();

        $reviews = Review::with(['project', 'client'])
            ->where('target_user_id', $user->id)
            ->latest()
            ->paginate(10);

        return Inertia::render('Reviews/Index', [
            'reviews' => $reviews
        ]);
    }
}
