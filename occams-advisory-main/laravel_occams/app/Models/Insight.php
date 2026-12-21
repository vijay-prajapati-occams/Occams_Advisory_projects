<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Insight extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'sequence', 'active'];

    public function insight_images(): HasMany
    {
        return $this->hasMany(InsightImage::class)
            ->where('active', 1)
            ->orderBy('sequence', 'ASC');
    }
}
