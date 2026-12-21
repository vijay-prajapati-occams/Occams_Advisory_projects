<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CaseStudyAuthor extends Model
{
    use HasFactory;

    protected $table = 'case_study_authors';

    protected $fillable = ['name', 'status'];
}
