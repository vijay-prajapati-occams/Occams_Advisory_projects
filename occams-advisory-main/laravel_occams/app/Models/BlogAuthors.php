<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlogAuthors extends Model
{
    use HasFactory;

    protected $table = 'blog_authors';

    protected $fillable = ['name','status'];

    public function posts()
    {
        return $this->hasMany(Blogposts::class, 'created_by');
    }
}
