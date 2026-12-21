<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
// use App\Models\BlogAuthors;

class Blogposts extends Model
{
    use HasFactory;

    protected $table = 'blogposts';

    public function category(): HasOne
    {
        return $this->hasOne(BlogpostCategory::class,'id','blogpost_category_id');
    }

    public function author()
    {
        return $this->belongsTo(BlogAuthors::class, 'created_by');
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
    public function views()
{
    return $this->hasMany(BlogPostView::class, 'blog_post_id');
}
public function likes()
{
    return $this->hasMany(BlogPostLike::class, 'blog_post_id');
}
}
class BlogPostView extends Model
{
    protected $fillable = ['blog_post_id', 'ip_address'];
}
