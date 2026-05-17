<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'conversation_id',
        'user_id',
        'message',
        'attachments',
        'read_at'
    ];

    protected $casts = [
        'attachments' => 'array',
        'read_at' => 'datetime'
    ];

    /**
     * Отношения
     */
    public function conversation()
    {
        return $this->belongsTo(Conversation::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Пометить сообщение как прочитанное
     */
    public function markAsRead()
    {
        if (is_null($this->read_at)) {
            $this->update(['read_at' => now()]);
        }
    }

    /**
     * Проверить, прочитано ли сообщение
     */
    public function isRead()
    {
        return !is_null($this->read_at);
    }

    /**
     * Проверить, принадлежит ли сообщение пользователю
     */
    public function isOwnedBy($userId)
    {
        return $this->user_id == $userId;
    }
}
