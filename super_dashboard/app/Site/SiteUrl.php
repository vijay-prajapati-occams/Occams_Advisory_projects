<?php

namespace App\Site;

use App\Models\Agency;

/**
 * Builds every link on a tenant website.
 *
 * On the agency's own host the base is empty ("/packages"). Inside the dashboard the same
 * templates are rendered under a preview prefix ("/admin/agencies/7/preview/packages"), so
 * themes must never hard-code paths – always go through this class / the site_url() helper.
 */
final class SiteUrl
{
    private string $base = '';

    private ?string $publicRoot = null;

    public function configure(Agency $agency, string $base = ''): void
    {
        $this->base = rtrim($base, '/');
        $this->publicRoot = $agency->exists ? rtrim((string) $agency->url('/'), '/') : null;
    }

    public function base(): string
    {
        return $this->base;
    }

    /** @param array<string, mixed> $query */
    public function to(string $path = '/', array $query = []): string
    {
        // Absolute and special-scheme links pass through untouched.
        if (preg_match('#^(https?:)?//|^(mailto|tel|sms):|^\##i', $path)) {
            return $path;
        }

        $url = $this->base.'/'.ltrim($path, '/');
        $url = $url === '' ? '/' : $url;

        $query = array_filter($query, fn ($value) => $value !== null && $value !== '' && $value !== []);

        return $query ? $url.'?'.http_build_query($query) : $url;
    }

    public function home(): string
    {
        return $this->to('/');
    }

    /** @param array<string, mixed> $query */
    public function packages(array $query = []): string
    {
        return $this->to('/packages', $query);
    }

    public function package(string $slug): string
    {
        return $this->to('/packages/'.$slug);
    }

    public function page(string $slug): string
    {
        return $this->to('/'.$slug);
    }

    public function inquiry(): string
    {
        return $this->to('/inquiry');
    }

    /** Canonical, always on the agency's public primary domain (never the preview prefix). */
    public function canonical(string $path = '/'): ?string
    {
        return $this->publicRoot === null ? null : $this->publicRoot.'/'.ltrim($path, '/');
    }
}
