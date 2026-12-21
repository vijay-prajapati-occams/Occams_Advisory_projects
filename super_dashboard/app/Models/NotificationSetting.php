<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationSetting extends Model
{
    protected $fillable = ['agency_id', 'event', 'channel', 'is_enabled', 'recipients'];

    protected function casts(): array
    {
        return ['is_enabled' => 'boolean', 'recipients' => 'array'];
    }

    /** Lead events that have a platform-wide default (rows with agency_id NULL). */
    public const array LEAD_EVENTS = [
        'inquiry_received' => 'New inquiry',
        'quotation_requested' => 'New quotation request',
    ];

    public function scopePlatformDefaults(\Illuminate\Database\Eloquent\Builder $query): void
    {
        $query->whereNull('agency_id')->where('channel', 'mail');
    }

    /** The platform-wide default for an event, or null when none has been saved (= enabled, no extra recipients). */
    public static function platformDefault(string $event): ?self
    {
        return static::query()->platformDefaults()->where('event', $event)->orderBy('id')->first();
    }

    /**
     * Create or update the platform default. agency_id is NULL, which a unique index does not protect,
     * so the row is looked up explicitly instead of relying on updateOrCreate + the constraint.
     *
     * @param  list<string>  $recipients
     */
    public static function savePlatformDefault(string $event, bool $enabled, array $recipients): self
    {
        $setting = static::platformDefault($event) ?? new self(['agency_id' => null, 'event' => $event, 'channel' => 'mail']);
        $setting->fill(['is_enabled' => $enabled, 'recipients' => array_values($recipients) ?: null])->save();

        return $setting;
    }

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }
}
