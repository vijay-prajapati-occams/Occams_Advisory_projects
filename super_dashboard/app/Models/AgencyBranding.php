<?php

namespace App\Models;

use App\Models\Concerns\BelongsToAgency;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AgencyBranding extends Model
{
    use BelongsToAgency;

    protected $table = 'agency_branding';

    protected $fillable = [
        'agency_id', 'logo_media_id', 'logo_light_media_id', 'favicon_media_id', 'tokens', 'fonts',
        'header_style', 'footer_style', 'theme_options',
    ];

    protected function casts(): array
    {
        return ['tokens' => 'array', 'fonts' => 'array', 'theme_options' => 'array'];
    }

    public function logo(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class, 'logo_media_id');
    }

    /** Optional variant for dark headers / footers. */
    public function logoLight(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class, 'logo_light_media_id');
    }

    public function favicon(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class, 'favicon_media_id');
    }

    public function option(string $key, mixed $default = null): mixed
    {
        return data_get($this->theme_options, $key, $default);
    }
}
