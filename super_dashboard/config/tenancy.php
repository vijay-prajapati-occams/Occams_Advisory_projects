<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Central domains
    |--------------------------------------------------------------------------
    | Hosts that serve the Super Admin dashboard. They never resolve to a tenant.
    */
    'central_domains' => array_values(array_filter(array_map(
        'trim',
        explode(',', (string) env('TENANCY_CENTRAL_DOMAINS', 'localhost,127.0.0.1')),
    ))),

    /*
    |--------------------------------------------------------------------------
    | Managed subdomains
    |--------------------------------------------------------------------------
    | Every agency receives <slug>.<base_domain>. In production point a wildcard
    | DNS record (*.demo.example.com) and a wildcard certificate at the app.
    */
    'base_domain' => strtolower((string) env('TENANCY_BASE_DOMAIN', 'localhost')),
    'scheme' => env('TENANCY_SCHEME', 'http'),
    'port' => env('TENANCY_PORT'),

    // Labels that can never be claimed as an agency subdomain.
    'reserved_subdomains' => [
        'www', 'admin', 'api', 'app', 'mail', 'smtp', 'ftp', 'cdn', 'static', 'assets', 'media',
        'status', 'support', 'help', 'docs', 'blog', 'dashboard', 'login', 'auth', 'sites',
        'preview', 'staging', 'test', 'dev', 'ns1', 'ns2', 'horizon', 'localhost',
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom domains
    |--------------------------------------------------------------------------
    */
    'cname_target' => env('TENANCY_CNAME_TARGET', 'sites.localhost'),
    'txt_record_prefix' => '_taf-verify',
    'domain_verifier' => env('TENANCY_DOMAIN_VERIFIER', 'dns'),   // dns | fake

    // How long a resolved host → agency mapping is cached (seconds).
    'resolution_cache_ttl' => 300,

    /*
    |--------------------------------------------------------------------------
    | Public page cache
    |--------------------------------------------------------------------------
    | Rendered pages of published websites are cached per agency + content version.
    | Enable in production (needs a shared cache store such as Redis).
    */
    'page_cache' => [
        'enabled' => (bool) env('SITE_PAGE_CACHE', false),
        'ttl' => (int) env('SITE_PAGE_CACHE_TTL', 600),
    ],

    // Lifetime of a shared preview session on the tenant host (minutes).
    'preview_session_minutes' => 120,
];
