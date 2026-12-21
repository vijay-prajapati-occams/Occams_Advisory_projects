<?php

namespace App\Models;

use App\Enums\AgencyStatus;
use App\Models\Concerns\Auditable;
use App\Themes\ThemeTokens;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * The tenant. Everything a single agency website owns hangs off this record.
 */
class Agency extends Model
{
    use Auditable, HasFactory, SoftDeletes;

    protected $fillable = [
        'uuid', 'name', 'slug', 'status', 'theme_id', 'tagline', 'short_description', 'about', 'email', 'phone',
        'whatsapp', 'address', 'city', 'state', 'country', 'social_links', 'business_hours', 'is_demo',
        'preview_token', 'idempotency_key', 'cloned_from_id', 'created_by', 'published_at', 'suspended_at',
    ];

    protected $hidden = ['preview_token', 'idempotency_key'];

    protected function casts(): array
    {
        return [
            'status' => AgencyStatus::class,
            'social_links' => 'array',
            'business_hours' => 'array',
            'is_demo' => 'boolean',
            'published_at' => 'datetime',
            'suspended_at' => 'datetime',
        ];
    }

    // --- Relations ---------------------------------------------------------------------------

    public function theme(): BelongsTo
    {
        return $this->belongsTo(Theme::class);
    }

    public function domains(): HasMany
    {
        return $this->hasMany(AgencyDomain::class);
    }

    public function primaryDomain(): HasOne
    {
        return $this->hasOne(AgencyDomain::class)->where('is_primary', true);
    }

    public function branding(): HasOne
    {
        return $this->hasOne(AgencyBranding::class);
    }

    public function settings(): HasOne
    {
        return $this->hasOne(AgencySettings::class);
    }

    public function destinations(): BelongsToMany
    {
        return $this->belongsToMany(Destination::class, 'agency_destinations')
            ->withPivot(['is_primary', 'sort_order'])
            ->orderByPivot('sort_order');
    }

    public function agencyPackages(): HasMany
    {
        return $this->hasMany(AgencyPackage::class);
    }

    public function pages(): HasMany
    {
        return $this->hasMany(WebsitePage::class);
    }

    public function menus(): HasMany
    {
        return $this->hasMany(NavigationMenu::class);
    }

    public function inquiries(): HasMany
    {
        return $this->hasMany(Inquiry::class);
    }

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
    }

    public function quotations(): HasMany
    {
        return $this->hasMany(Quotation::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function clonedFrom(): BelongsTo
    {
        return $this->belongsTo(self::class, 'cloned_from_id');
    }

    // --- Scopes ------------------------------------------------------------------------------

    public function scopeAccessibleBy(Builder $query, User $user): void
    {
        if (! $user->isSuperAdmin()) {
            $query->whereIn($this->qualifyColumn('id'), $user->accessibleAgencyIds());
        }
    }

    public function scopeSearch(Builder $query, ?string $term): void
    {
        if (blank($term)) {
            return;
        }

        $like = '%'.str_replace(['%', '_'], ['\%', '\_'], mb_strtolower($term)).'%';

        $query->where(function (Builder $q) use ($like): void {
            $q->whereRaw('lower(name) like ?', [$like])
                ->orWhereRaw('lower(slug) like ?', [$like])
                ->orWhereRaw('lower(coalesce(email, \'\')) like ?', [$like])
                ->orWhereHas('domains', fn (Builder $d) => $d->whereRaw('lower(host) like ?', [$like]));
        });
    }

    // --- Behaviour ---------------------------------------------------------------------------

    public function isPublished(): bool
    {
        return $this->status === AgencyStatus::Published;
    }

    /** Public URL on the primary domain (falls back to the managed subdomain host). */
    public function url(string $path = '/'): ?string
    {
        $domain = $this->primaryDomain ?? $this->domains->first();

        return $domain?->url($path);
    }

    /** Shareable link that unlocks an unpublished site for a limited-time preview session. */
    public function previewUrl(): ?string
    {
        $base = $this->url('/');

        return $base ? $base.'?preview='.$this->preview_token : null;
    }

    public function tokens(): ThemeTokens
    {
        return ThemeTokens::resolve($this->theme?->default_tokens ?? [], $this->branding?->tokens ?? []);
    }

    /** Bumps the version used in every tenant cache key, invalidating cached site data. */
    public function touchContent(): void
    {
        static::withoutEvents(fn () => $this->newQuery()->whereKey($this->getKey())->increment('content_version'));
        $this->content_version = ((int) $this->content_version) + 1;
    }

    public function whatsappLink(?string $message = null): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->whatsapp);

        if ($digits === '' || $digits === null) {
            return null;
        }

        return 'https://wa.me/'.$digits.($message ? '?text='.rawurlencode($message) : '');
    }

    /** One-line postal address built only from the parts that were actually provided. */
    public function fullAddress(): ?string
    {
        $parts = array_filter([$this->address, $this->city, $this->state, $this->country]);

        return $parts ? implode(', ', $parts) : null;
    }

    public function hasContactDetails(): bool
    {
        return filled($this->email) || filled($this->phone) || filled($this->whatsapp) || filled($this->fullAddress());
    }
}
