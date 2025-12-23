<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    // Allow mass assignment for common post fields
    protected $fillable = [
        'user_id',
        'slug',
        'title',
        'content',
        'category',
        'image',
        'tags',
    ];

    protected $casts = [
        // if tags stored as comma separated string, leave as string; if JSON, adjust accordingly
    ];
}
