<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\ChatController;
use App\Http\Controllers\API\MessageController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->group(function () {
    // Диалоги
    // Route::get('/conversations', [ChatController::class, 'index']);
    // Route::post('/conversations', [ChatController::class, 'store']);
    // Route::get('/conversations/{conversation}', [ChatController::class, 'show']);

    // Сообщения
    // Route::get('/conversations/{conversation}/messages', [MessageController::class, 'index']);
    // Route::post('/conversations/{conversation}/messages', [MessageController::class, 'store']);
    // Route::delete('/conversations/{conversation}/messages/{message}', [MessageController::class, 'destroy']);
    // Route::post('/conversations/{conversation}/read', [MessageController::class, 'markAsRead']);

    // Статистика для админа
    Route::prefix('admin')->middleware('admin')->group(function () {
        Route::get('/stats', function () {
            return response()->json([
                'users' => \App\Models\User::count(),
                'projects' => \App\Models\Project::count(),
                'bids' => \App\Models\Bid::count()
            ]);
        });
    });
});

// Публичные API (если нужны)
Route::get('/categories', [\App\Http\Controllers\CategoryController::class, 'apiIndex']);
Route::get('/skills', [\App\Http\Controllers\UserController::class, 'getSkills']);
