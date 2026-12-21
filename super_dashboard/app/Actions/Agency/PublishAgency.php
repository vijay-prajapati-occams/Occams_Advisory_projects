<?php

namespace App\Actions\Agency;

use App\Enums\AgencyStatus;
use App\Enums\PageStatus;
use App\Enums\PageType;
use App\Exceptions\WebsiteNotReadyException;
use App\Models\Agency;
use App\Models\Theme;
use App\Models\WebsitePage;
use App\Tenancy\DomainResolver;

/**
 * Makes a website live – but only after proving it can actually be served:
 * an active primary domain that resolves to this agency, an active theme and a published homepage.
 */
class PublishAgency
{
    public function __construct(private readonly DomainResolver $resolver) {}

    public function handle(Agency $agency): Agency
    {
        $problems = $this->problems($agency);

        if ($problems !== []) {
            throw new WebsiteNotReadyException($problems);
        }

        $agency->forceFill([
            'status' => AgencyStatus::Published,
            'published_at' => $agency->published_at ?? now(),
            'suspended_at' => null,
        ])->save();

        $agency->touchContent();

        return $agency;
    }

    /** @return list<string> human-readable reasons the site cannot go live (empty = ready) */
    public function problems(Agency $agency): array
    {
        $problems = [];

        $domain = $agency->domains()->withoutGlobalScopes()->where('is_primary', true)->first();

        if ($domain === null || ! $domain->isActive()) {
            $problems[] = 'The website has no active primary domain.';
        } else {
            $this->resolver->forget($domain->host);

            if ($this->resolver->resolve($domain->host)?->getKey() !== $agency->getKey()) {
                $problems[] = "The domain {$domain->host} does not resolve to this website.";
            }
        }

        // Queried directly: callers may have loaded the theme relation with a partial column list.
        if (! Theme::query()->whereKey($agency->theme_id)->value('is_active')) {
            $problems[] = 'The selected theme is not available.';
        }

        $home = WebsitePage::query()->withoutGlobalScopes()
            ->where('agency_id', $agency->getKey())->where('type', PageType::Home)->first();

        if ($home === null || $home->status !== PageStatus::Published || empty($home->published_sections)) {
            $problems[] = 'The homepage has not been published yet.';
        }

        if ($agency->status === AgencyStatus::Archived) {
            $problems[] = 'Archived websites must be restored before they can be published.';
        }

        return $problems;
    }
}
