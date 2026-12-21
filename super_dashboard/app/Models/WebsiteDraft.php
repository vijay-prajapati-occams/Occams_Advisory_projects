<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Server-side state of the "Create Website" wizard. Its UUID is the idempotency key
 * for generation, so a double-submitted wizard can only ever create one agency.
 */
class WebsiteDraft extends Model
{
    use HasUuids;

    protected $fillable = ['user_id', 'agency_id', 'step', 'payload'];

    protected function casts(): array
    {
        return ['payload' => 'array', 'step' => 'integer'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }
}
