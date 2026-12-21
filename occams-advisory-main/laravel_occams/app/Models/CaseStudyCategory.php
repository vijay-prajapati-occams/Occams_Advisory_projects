<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CaseStudyCategory extends Model
{
    use HasFactory;

    protected $table = 'case_study_categories';

    protected $fillable = ['name', 'slug', 'sequence', 'active'];

    public function caseStudies()
    {
        return $this->hasMany(CaseStudy::class, 'case_study_category_id');
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
