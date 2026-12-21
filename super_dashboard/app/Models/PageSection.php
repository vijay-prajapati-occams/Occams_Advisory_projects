<?php

namespace App\Models;

use App\Enums\SectionType;
use App\Models\Concerns\BelongsToAgency;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class PageSection extends Model
{
    use BelongsToAgency;

    protected $fillable = [
        'agency_id', 'website_page_id', 'type', 'label', 'variant', 'data', 'is_visible', 'hide_on_mobile',
        'hide_on_desktop', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'type' => SectionType::class,
            'data' => 'array',
            'is_visible' => 'boolean',
            'hide_on_mobile' => 'boolean',
            'hide_on_desktop' => 'boolean',
        ];
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(WebsitePage::class, 'website_page_id');
    }

    /** Media referenced inside the section data – kept in sync so in-use files cannot be deleted. */
    public function mediaAssets(): BelongsToMany
    {
        return $this->belongsToMany(MediaAsset::class, 'page_section_media');
    }

    /** The frozen shape stored in website_pages.published_sections. */
    public function toSnapshot(): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type->value,
            'variant' => $this->variant,
            'data' => $this->data ?? [],
            'is_visible' => $this->is_visible,
            'hide_on_mobile' => $this->hide_on_mobile,
            'hide_on_desktop' => $this->hide_on_desktop,
        ];
    }
}
