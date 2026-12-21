<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class AuditLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id', 'agency_id', 'action', 'subject_type', 'subject_id', 'description', 'changes', 'ip_address',
        'user_agent', 'created_at',
    ];

    protected function casts(): array
    {
        return ['changes' => 'array', 'created_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class)->withTrashed();
    }

    public function subject(): MorphTo
    {
        return $this->morphTo();
    }

    /** "agency.updated" → "agency": the part of the action before the first dot. */
    public function group(): string
    {
        return explode('.', (string) $this->action, 2)[0];
    }

    public function scopeInGroup(Builder $query, string $group): void
    {
        $query->where(fn (Builder $q) => $q->where('audit_logs.action', $group)->orWhere('audit_logs.action', 'like', str_replace(['%', '_'], ['\%', '\_'], $group).'.%'));
    }

    /** Case-insensitive match on the description or the action key. */
    public function scopeSearch(Builder $query, ?string $term): void
    {
        if (blank($term)) {
            return;
        }

        $like = \App\Support\Admin\TableQuery::like($term);

        $query->where(fn (Builder $q) => $q
            ->whereRaw('lower(audit_logs.description) like ?', [$like])
            ->orWhereRaw('lower(audit_logs.action) like ?', [$like]));
    }

    public function scopeVisibleTo(Builder $query, User $user): void
    {
        if (! $user->isSuperAdmin()) {
            $query->whereIn('agency_id', $user->accessibleAgencyIds());
        }
    }
}
