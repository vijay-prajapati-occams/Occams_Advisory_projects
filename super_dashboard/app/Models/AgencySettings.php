<?php

namespace App\Models;

use App\Models\Concerns\BelongsToAgency;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AgencySettings extends Model
{
    use BelongsToAgency;

    protected $fillable = [
        'agency_id', 'currency', 'locale', 'timezone', 'seo_title', 'seo_title_suffix', 'seo_description',
        'og_media_id', 'robots', 'package_indexing', 'robots_txt_extra', 'show_whatsapp_button',
        'show_sample_price_label', 'lead_notification_emails', 'extra',
    ];

    protected function casts(): array
    {
        return [
            'show_whatsapp_button' => 'boolean',
            'show_sample_price_label' => 'boolean',
            'lead_notification_emails' => 'array',
            'extra' => 'array',
        ];
    }

    public function ogMedia(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class, 'og_media_id');
    }

    public const array ROBOTS_OPTIONS = [
        'index,follow' => 'Index pages and follow links',
        'noindex,follow' => 'Do not index, but follow links',
        'index,nofollow' => 'Index pages, do not follow links',
        'noindex,nofollow' => 'Do not index or follow',
    ];

    public const array PACKAGE_INDEXING = ['all', 'customised_only', 'none'];
}
