<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Auth\GithubController;
use App\Http\Controllers\AuthController;
// use App\Http\Controllers\BasketController;
use App\Http\Controllers\BidController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\FreelancerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Главная страница
Route::get('/', [HomeController::class, 'index'])->name('home');

// Аутентификация
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// =====================
// GitHub OAuth Маршруты
// =====================
Route::get('/auth/github', [GithubController::class, 'redirectToGithub'])->name('auth.github');
Route::get('/auth/github/callback', [GithubController::class, 'handleGithubCallback']);
Route::get('/debug/auth', function() {
    dd([
        'auth_check' => auth()->check(),
        'auth_user' => auth()->user(),
        'session_id' => session()->getId(),
        'session_all' => session()->all(),
    ]);
});

// Публичные маршруты
Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projects/{project:slug}/', [ProjectController::class, 'show'])->name('projects.show');
Route::get('/freelancers', [UserController::class, 'index'])->name('freelancers.index');
Route::get('/freelancers/{user}', [UserController::class, 'show'])->name('freelancers.show');
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');


// Защищенные маршруты для обычных пользователей
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Проекты и создание
    Route::get('/project/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::put('/projects/{project}/complete', [ProjectController::class, 'complete'])->name('projects.complete');
    Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');

    // Заявки
    Route::post('/projects/{project}/bids', [BidController::class, 'store'])->name('bids.store');
    Route::patch('/bids/{bid}/accept', [BidController::class, 'accept'])->name('bids.accept');

    // Профиль
    Route::get('/profile', [UserController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [UserController::class, 'update'])->name('profile.update');
    Route::post('/profile/avatar/upload', [UserController::class, 'uploadAvatar'])->name('profile.avatar.upload');


    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/favorites/{project}/toggle', [FavoriteController::class, 'toggle'])->name('favorites.toggle');


    // Отзывы
    Route::post('/projects/{project}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::put('/reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
    Route::get('/my-reviews', [ReviewController::class, 'userReviews'])->name('reviews.user');

    // ===== ОТЗЫВЫ НА ФРИЛАНСЕРОВ =====
    Route::post('/freelancers/{id}/reviews', [FreelancerController::class, 'storeReview'])->name('freelancers.reviews.store');

    // Выход
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


    Route::get('/checkout/{project}/{bid}', [CheckoutController::class, 'index'])->name('checkout.index');

    // Создание заказа и платежа
    Route::post('/checkout/{bid}/process', [CheckoutController::class, 'process'])->name('checkout.process');

    // Успешная оплата
    Route::get('/payment/success', [PaymentController::class, 'success'])->name('payment.success');

    // Callback от ЮKassa
    Route::post('/payment/webhook', [PaymentController::class, 'webhook'])->name('payment.webhook');

});

// Админ-панель (дополнительный middleware 'admin')
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', [AdminController::class, 'dashboard'])->name('dashboard'); // БЕЗ слеша в начале!

    // Управление пользователями
    Route::get('users', [AdminController::class, 'users'])->name('users.index');
    Route::put('/users/{user}/role', [AdminController::class, 'updateUserStatus'])->name('admin.updateStatus');
    Route::post('users/{user}/toggle-status', [AdminController::class, 'toggleUserStatus'])->name('users.toggle-status');
    Route::delete('users/{user}', [AdminController::class, 'deleteUser'])->name('users.delete');

    // Управление проектами
    Route::get('/projects', [AdminController::class, 'projects'])->name('projects.index');
    Route::delete('/projects/{project}', [ProjectController::class, 'deleteProject'])->name('projects.destroy');

    // Модерация чатов
    Route::get('/conversations', [AdminController::class, 'conversations'])->name('conversations.index');
    Route::get('/conversations/{conversation}/messages', [AdminController::class, 'conversationMessages'])->name('conversations.messages');

    // Экспорт статистики
    Route::get('/export', [AdminController::class, 'exportStats'])->name('export');

    // Управление категориями
    Route::get('/categories', [CategoryController::class, 'adminIndex'])->name('categories.index');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.delete');

});

Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
// Платежи
Route::get('/payment/success', [PaymentController::class, 'success'])->name('payment.success');
Route::get('/payment/cancel', [PaymentController::class, 'cancel'])->name('payment.cancel');
Route::post('/payment/webhook', [PaymentController::class, 'webhook'])->name('payment.webhook');

// // Корзина
// Route::get('/bascet',[BasketController::class, 'basket'])->name('bascet.index');

// Резервный маршрут
Route::fallback(function () {
    return inertia('Error/404');
});
