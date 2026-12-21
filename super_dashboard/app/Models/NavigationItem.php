<?php

namespace App\Models;

use App\Models\Concerns\BelongsToAgency;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NavigationItem extends Model
{
    use BelongsToAgency;

    protected $fillable = [
        'agency_id', 'navigation_menu_id', 'parent_id', 'label', 'type', 'website_page_id', 'url',
        'open_in_new_tab', 'is_visible', 'sort_order',
    ];

    protected function casts(): array
    {
        return ['open_in_new_tab' => 'boolean', 'is_visible' => 'boolean'];
    }

    public function menu(): BelongsTo
    {
        return $this->belongsTo(NavigationMenu::class, 'navigation_menu_id');
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(WebsitePage::class, 'website_page_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort_order');
    }

    public const array TYPES = ['page', 'packages', 'url'];

    /** http(s) URL or a site-relative path – the only link targets a menu may carry. */
    public const string URL_PATTERN = '#^(https?://[^\s<>"\'`]+|/(?!/)[^\s<>"\'`]*)$#i';
}
