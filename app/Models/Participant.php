<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Participant extends Model
{
    use HasFactory;

    protected $fillable = [
        'conversation_id',
        'user_id',
        'last_read_at'
    ];

    protected $casts = [
        'last_read_at' => 'datetime'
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
     * Обновить время последнего прочтения
     */
    public function updateLastRead()
    {
        $this->update(['last_read_at' => now()]);
    }
}
