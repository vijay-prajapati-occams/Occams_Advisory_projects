<?php

use App\Site\SiteUrl;
use Illuminate\Support\HtmlString;

if (! function_exists('site_url')) {
    /**
     * Link inside the current agency website (respects dashboard preview prefixes).
     *
     * @param  array<string, mixed>  $query
     */
    function site_url(string $path = '/', array $query = []): string
    {
        return app(SiteUrl::class)->to($path, $query);
    }
}

if (! function_exists('admin_url')) {
    /**
     * Absolute dashboard URL on the central domain (APP_URL), regardless of which host the current
     * request or queued job is running for. Use this in notifications and e-mails.
     *
     * @param  array<string, mixed>|int|string  $parameters
     */
    function admin_url(string $route, mixed $parameters = []): string
    {
        return rtrim((string) config('app.url'), '/').route($route, $parameters, false);
    }
}

if (! function_exists('icon')) {
    /** Inline SVG icon from resources/data/icons.json (Lucide, ISC licence). Decorative by default. */
    function icon(string $name, string $class = '', ?string $label = null, float $stroke = 1.75): HtmlString
    {
        static $icons = null;
        $icons ??= json_decode((string) file_get_contents(resource_path('data/icons.json')), true) ?: [];

        $body = $icons[$name] ?? $icons['compass'] ?? '';
        $a11y = $label !== null ? 'role="img" aria-label="'.e($label).'"' : 'aria-hidden="true" focusable="false"';

        return new HtmlString(
            '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" '
            .'stroke-width="'.$stroke.'" stroke-linecap="round" stroke-linejoin="round" class="icon '.e($class).'" '.$a11y.'>'.$body.'</svg>'
        );
    }
}
