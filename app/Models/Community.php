<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Community extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'communities';

    protected $fillable = [
        'name',
        'description',
        'category',
        'purpose',
        'created_by',
        'created_at',
    ];
}