<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'user_id',
        'project_id',
        'amount',
        'status',
        'payment_id',
        'payment_status',
        'payment_details'
    ];

    protected $casts = [
        'payment_details' => 'array'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    // Генерация уникального номера заказа
    public static function generateOrderNumber()
    {
        return 'ORD-' . strtoupper(uniqid());
    }
}
