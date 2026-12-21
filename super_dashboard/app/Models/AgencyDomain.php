<?php

namespace App\Models;

use App\Enums\DomainStatus;
use App\Enums\DomainType;
use App\Models\Concerns\BelongsToAgency;
use App\Tenancy\DomainResolver;
use Illuminate\Database\Eloquent\Model;

class AgencyDomain extends Model
{
    use BelongsToAgency;

    protected $fillable = [
        'agency_id', 'host', 'type', 'status', 'is_primary', 'verification_token', 'verification_method',
        'verified_at', 'last_checked_at', 'last_error', 'ssl_status',
    ];

    protected $hidden = ['verification_token'];

    /*
     | ssl_status values. The application never issues certificates itself, so these only describe what is known:
     |   managed          – a managed subdomain, covered by the platform's wildcard certificate
     |   pending          – a custom domain that is not verified yet (no certificate can be issued for it)
     |   action_required  – verified; a certificate still has to be issued on the web server / proxy
     |   active           – the last HTTPS check reached the domain over a valid certificate
     */
    public const string SSL_MANAGED = 'managed';

    public const string SSL_PENDING = 'pending';

    public const string SSL_ACTION_REQUIRED = 'action_required';

    public const string SSL_ACTIVE = 'active';

    protected function casts(): array
    {
        return [
            'type' => DomainType::class,
            'status' => DomainStatus::class,
            'is_primary' => 'boolean',
            'verified_at' => 'datetime',
            'last_checked_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        // The host → agency mapping is cached; drop it whenever a domain row changes.
        $forget = function (AgencyDomain $domain): void {
            $resolver = app(DomainResolver::class);
            $resolver->forget($domain->host);
            if ($domain->isDirty('host') && $domain->getOriginal('host')) {
                $resolver->forget($domain->getOriginal('host'));
            }
        };

        static::saved($forget);
        static::deleted($forget);
    }

    public function isActive(): bool
    {
        return $this->status === DomainStatus::Active;
    }

    public function isCustom(): bool
    {
        return $this->type === DomainType::Custom;
    }

    public function isManaged(): bool
    {
        return $this->type === DomainType::Subdomain;
    }

    /** Ownership has been proven (managed subdomains are verified by definition). */
    public function isVerified(): bool
    {
        return $this->isManaged() || $this->verified_at !== null;
    }

    /** Case-insensitive match on the hostname or the owning agency's name. */
    public function scopeSearch(\Illuminate\Database\Eloquent\Builder $query, ?string $term): void
    {
        if (blank($term)) {
            return;
        }

        $like = \App\Support\Admin\TableQuery::like($term);

        $query->where(function ($q) use ($like): void {
            $q->whereRaw('lower(agency_domains.host) like ?', [$like])
                ->orWhereHas('agency', fn ($a) => $a->whereRaw('lower(name) like ?', [$like]));
        });
    }

    public function url(string $path = '/'): string
    {
        // Managed subdomains follow the platform scheme/port; verified custom domains are always HTTPS in production.
        $scheme = config('tenancy.scheme', 'https');
        $port = config('tenancy.port');
        $authority = $this->host.(($port && ! in_array((int) $port, [80, 443], true)) ? ':'.$port : '');

        return $scheme.'://'.$authority.'/'.ltrim($path, '/');
    }

    /** DNS record name the owner must create to prove control of a custom domain. */
    public function txtRecordName(): string
    {
        return config('tenancy.txt_record_prefix').'.'.$this->host;
    }
}
