<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ThemePreset extends Model
{
    protected $fillable = ['theme_id', 'name', 'tokens', 'is_system', 'sort_order'];

    protected function casts(): array
    {
        return ['tokens' => 'array', 'is_system' => 'boolean'];
    }

    public function theme(): BelongsTo
    {
        return $this->belongsTo(Theme::class);
    }
}
