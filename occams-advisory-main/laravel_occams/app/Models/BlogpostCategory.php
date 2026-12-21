<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlogpostCategory extends Model
{
    use HasFactory;

    protected $table = 'blogpost_categories';

    protected $fillable = ['name', 'slug', 'sequence', 'active'];

    public function posts()
    {
        return $this->hasMany(Blogposts::class, 'blogpost_category_id');
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

}
