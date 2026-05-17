<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'category_id',
        'title',
        'slug',
        'description',
        'budget',
        'deadline',
        'status',
        'skills_required',
        'published_at' 
    ];

    protected $casts = [
        'skills_required' => 'array',
        'deadline' => 'date',
        'published_at' => 'datetime',
    ];

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function bids()
    {
        return $this->hasMany(Bid::class);
    }

    public function acceptedBid()
    {
        return $this->hasOne(Bid::class)->where('status', 'accepted');
    }


    // Добавь в конец класса Project.php

/**
 * Диалоги связанные с проектом
 */
public function conversations()
{
    return $this->hasMany(Conversation::class);
}

/**
 * Получить диалог между заказчиком и фрилансером по проекту
 */
public function getConversationBetween($userId1, $userId2)
{
    return $this->conversations()
        ->whereHas('participants', function ($q) use ($userId1) {
            $q->where('user_id', $userId1);
        })
        ->whereHas('participants', function ($q) use ($userId2) {
            $q->where('user_id', $userId2);
        })
        ->first();
}

}
