<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Requirement extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'requirements';

    protected $fillable = [
        'community_name',
        'question',
        'type',
        'options',
        'required',
    ];
}