<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CaseStudyLike extends Model
{
    protected $fillable = ['case_study_id', 'ip_address'];
}
