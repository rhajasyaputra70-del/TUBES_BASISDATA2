<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class JoinRequest extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'join_requests';

    protected $fillable = [
        'user_email',
        'community_name',
        'status',
        'total_point',
        'created_at',
        'leave_reason',
        'left_at',
        'reject_reason',
        'rejected_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_email', 'email');
    }
}