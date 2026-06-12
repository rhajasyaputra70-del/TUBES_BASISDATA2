<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class RequirementAnswer extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'requirement_answers';

    protected $fillable = [
        'user_email',
        'community_name',
        'join_request_id',
        'question',
        'answer',
        'earned_point',
    ];
}