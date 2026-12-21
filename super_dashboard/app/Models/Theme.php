<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Theme extends Model
{
    protected $fillable = [
        'key', 'name', 'style', 'description', 'ideal_for', 'default_tokens', 'fonts', 'features', 'is_active', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'default_tokens' => 'array',
            'fonts' => 'array',
            'features' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function presets(): HasMany
    {
        return $this->hasMany(ThemePreset::class)->orderBy('sort_order');
    }

    public function agencies(): HasMany
    {
        return $this->hasMany(Agency::class);
    }

    /** Blade namespace for this theme's templates, e.g. "themes.luxe-voyage". */
    public function viewPath(): string
    {
        return 'themes.'.$this->key;
    }
}
