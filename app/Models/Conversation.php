<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'title',
        'type',
        'last_message_at'
    ];

    protected $casts = [
        'last_message_at' => 'datetime'
    ];

    /**
     * Отношения
     */
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function participants()
    {
        return $this->hasMany(Participant::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class)->latest();
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'participants')
                    ->withPivot('last_read_at')
                    ->withTimestamps();
    }

    /**
     * Последнее сообщение в диалоге
     */
    public function latestMessage()
    {
        return $this->hasOne(Message::class)->latestOfMany();
    }

    /**
     * Получить другого участника диалога
     */
    public function getOtherParticipant($currentUserId)
    {
        return $this->users()->where('users.id', '!=', $currentUserId)->first();
    }

    /**
     * Создать или найти диалог между пользователями
     */
    public static function getOrCreateBetweenUsers($user1, $user2, $projectId = null)
    {
        // Проверить существующий диалог
        $conversation = self::whereHas('participants', function ($q) use ($user1) {
                $q->where('user_id', $user1->id);
            })
            ->whereHas('participants', function ($q) use ($user2) {
                $q->where('user_id', $user2->id);
            })
            ->when($projectId, function ($q) use ($projectId) {
                $q->where('project_id', $projectId);
            })
            ->first();

        // Если диалог не найден, создать новый
        if (!$conversation) {
            $conversation = self::create([
                'project_id' => $projectId,
                'type' => $projectId ? 'project' : 'direct',
                'last_message_at' => now()
            ]);

            // Добавить участников
            $conversation->participants()->createMany([
                ['user_id' => $user1->id],
                ['user_id' => $user2->id]
            ]);
        }

        return $conversation;
    }

    /**
     * Количество непрочитанных сообщений для пользователя
     */
    public function unreadMessagesCount($userId)
    {
        return $this->messages()
            ->where('user_id', '!=', $userId)
            ->whereNull('read_at')
            ->count();
    }
}
