<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogPostLike extends Model
{
    protected $table = 'blog_post_likes';
    
    public $timestamps = false; // <-- Add this line

    protected $fillable = [
        'blog_post_id',
        'ip_address',
        'created_at',
    ];
}

