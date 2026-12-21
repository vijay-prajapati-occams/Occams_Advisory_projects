<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CaseStudy extends Model
{
    use HasFactory;

    protected $table = 'case_studies';

    protected $guarded = [];

    public function category()
    {
        return $this->belongsTo(CaseStudyCategory::class, 'case_study_category_id');
    }

    public function author()
    {
        return $this->belongsTo(CaseStudyAuthor::class, 'created_by');
    }

    public function views()
    {
        return $this->hasMany(CaseStudyView::class, 'case_study_id');
    }

    public function likes()
    {
        return $this->hasMany(CaseStudyLike::class, 'case_study_id');
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
