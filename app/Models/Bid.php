<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bid extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'freelancer_id',
        'proposal',
        'amount',
        'delivery_time',
        'status',
        'client_feedback',
        'accepted_at',
        'payment_status',
        'payment_id',
        'payment_details',
        'paid_at',
        'released_at'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'delivery_time' => 'integer',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function freelancer()
    {
        return $this->belongsTo(User::class, 'freelancer_id');
    }
}
