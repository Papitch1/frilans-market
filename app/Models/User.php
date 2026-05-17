<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'user_type',
        'phone',
        'bio',
        'avatar',
        'rating',
        'is_client',
        'balance',
        'hourly_rate',
        'completed_projects',
        'github_id',
        'github_username',
        'github_avatar',
        'email_verified_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'skills' => 'array',
        'rating' => 'decimal:2',
        'is_client' => 'boolean', // ← ДОБАВЬТЕ
        'balance' => 'decimal:2', // ← ДОБАВЬТЕ
        'hourly_rate' => 'decimal:2', // ← ДОБАВЬТЕ
    ];

    /**
     * ДОБАВЬТЕ ЭТИ АКСЕССОРЫ ДЛЯ INERTIA
     */

    /**
     * Аксессор для isClient (camelCase для фронтенда)
     */
    public function getIsClientAttribute()
{
    // Если есть поле is_client - используем его
    if (isset($this->attributes['is_client'])) {
        return (bool) $this->attributes['is_client'];
    }

    // Если есть user_type
    if (isset($this->attributes['user_type']) && !empty($this->attributes['user_type'])) {
        return $this->attributes['user_type'] === 'client';
    }

    // Дефолт - client
    return true;
}

    /**
     * Аксессор для isFreelancer (camelCase для фронтенда)
     */
    public function getIsFreelancerAttribute()
    {
        if (isset($this->attributes['is_client'])) {
            return !(bool) $this->attributes['is_client'];
        }
        return $this->user_type === 'freelancer';
    }

    /**
     * Получить user_type с учетом совместимости полей
     */
    public function getUserTypeAttribute($value)
    {
        // Если есть явно указанный user_type - используем его
        if (isset($this->attributes['user_type']) && !empty($this->attributes['user_type'])) {
            return $this->attributes['user_type'];
        }

        // Иначе определяем по is_client (для совместимости со старыми записями)
        if (isset($this->attributes['is_client'])) {
            return $this->attributes['is_client'] ? 'client' : 'freelancer';
        }

        return $value ?? 'client'; // Значение по умолчанию
    }

    /**
     * Отношения
     */

    // Проекты созданные пользователем (если он заказчик)
    public function projects()
    {
        return $this->hasMany(Project::class, 'client_id');
    }

    // Заявки пользователя (если он фрилансер)
    public function bids()
    {
        return $this->hasMany(Bid::class, 'freelancer_id');
    }

    // Отзывы о пользователе
    public function reviews()
    {
        return $this->hasMany(Review::class, 'freelancer_id');
    }

    /**
     * Scope методы для фильтрации
     */

    // Фрилансеры
    public function scopeFreelancers($query)
    {
        return $query->where('user_type', 'freelancer')
                    ->orWhere('is_client', false);
    }

    // Заказчики
    public function scopeClients($query)
    {
        return $query->where('user_type', 'client')
                    ->orWhere('is_client', true);
    }

    // Администраторы
    public function scopeAdmins($query)
    {
        return $query->where('user_type', 'admin');
    }

    /**
     * Проверка ролей
     */

    public function isClient()
    {
        return $this->isClient; // Используем аксессор
    }

    public function isFreelancer()
    {
        return $this->isFreelancer; // Используем аксессор
    }

    public function isAdmin()
    {
        return $this->user_type === 'admin';
    }

    /**
     * Получить навыки в виде массива
     */
    public function getSkillsArrayAttribute()
    {
        return $this->skills ?: [];
    }

    /**
     * Получить рейтинг в удобном формате
     */
    public function getFormattedRatingAttribute()
    {
        return number_format($this->rating, 1);
    }

    /**
     * ДОБАВЬТЕ ЭТОТ МЕТОД ДЛЯ Inertia
     * Определяет какие данные отправлять на фронтенд
     */
    public function toArray()
    {
        $array = parent::toArray();

        // Добавляем camelCase свойства для фронтенда
        $array['isClient'] = $this->isClient;
        $array['isFreelancer'] = $this->isFreelancer;

        return $array;
    }

    public function conversations()
    {
        return $this->belongsToMany(Conversation::class, 'participants')
                    ->withPivot('last_read_at')
                    ->withTimestamps()
                    ->latest('last_message_at');
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function unreadMessagesCount()
    {
        return $this->messages()
            ->whereNull('read_at')
            ->whereHas('conversation.participants', function ($q) {
                $q->where('user_id', $this->id);
            })
            ->count();
    }


//     /**
//  * Диалоги пользователя
//  */
// public function conversations()
// {
//     return $this->belongsToMany(Conversation::class, 'participants')
//                 ->withPivot('last_read_at')
//                 ->withTimestamps()
//                 ->latest('last_message_at');
// }

// /**
//  * Сообщения пользователя
//  */
// public function messages()
// {
//     return $this->hasMany(Message::class);
// }

// /**
//  * Количество непрочитанных сообщений
//  */
// public function unreadMessagesCount()
// {
//     return $this->messages()
//         ->whereNull('read_at')
//         ->whereHas('conversation.participants', function ($q) {
//             $q->where('user_id', $this->id);
//         })
//         ->count();
// }

/**
 * Получить диалог с другим пользователем
 */
public function getConversationWith($otherUserId, $projectId = null)
{
    return Conversation::whereHas('participants', function ($q) use ($otherUserId) {
            $q->where('user_id', $otherUserId);
        })
        ->whereHas('participants', function ($q) {
            $q->where('user_id', $this->id);
        })
        ->when($projectId, function ($q) use ($projectId) {
            $q->where('project_id', $projectId);
        })
        ->first();

    }
}
