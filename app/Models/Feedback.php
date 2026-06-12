<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Feedback extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'feedbacks';

    protected $fillable = [
        'user_email',
        'community_name',
        'rating',
        'feedback',
        'created_at',
    ];
}
