<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;

class GithubController extends Controller
{
    /**
     * Перенаправление на GitHub для аутентификации
     */
    public function redirectToGithub()
    {
        return Socialite::driver('github')->redirect();
    }

    /**
     * Обработка callback от GitHub
     */
    public function handleGithubCallback()
   {

    $client = new \GuzzleHttp\Client([
        'verify' => false, 
    ]);

    \Socialite::driver('github')->setHttpClient($client);

        try {
            $githubUser = Socialite::driver('github')->user();

            $user = User::where('email', $githubUser->getEmail())
                        ->orWhere('github_id', $githubUser->getId())
                        ->first();

            if (!$user) {
                $user = User::create([
                    'name' => $githubUser->getName() ?? $githubUser->getNickname(),
                    'email' => $githubUser->getEmail(),
                    'password' => bcrypt(Str::random(16)),
                    'github_id' => $githubUser->getId(),
                    'github_username' => $githubUser->getNickname(),
                    'github_avatar' => $githubUser->getAvatar(),
                    'user_type' => 'client',
                    'is_client' => true,
                    'email_verified_at' => now(),
                ]);
                // dd($githubUser);
            } else {
                $user->update([
                    'github_id' => $githubUser->getId(),
                    'github_username' => $githubUser->getNickname(),
                    'github_avatar' => $githubUser->getAvatar(),
                ]);
            }

            // // Очищаем Sanctum токены если есть
            // $user->tokens()->delete();
            Auth::login($user);

            // Регенерируем сессию
            session()->regenerate();
            session()->save();


            // Для Inertia - код 303 обязательно!
            return redirect()->route('dashboard');

        } catch (\Exception $e) {
            // dd($e);
            \Log::error('GitHub Auth Error: ' . $e->getMessage());
            return redirect()->route('login')->withErrors([
                'github' => 'Ошибка авторизации через GitHub. Попробуйте снова.'
            ]);
        }
    }
}
