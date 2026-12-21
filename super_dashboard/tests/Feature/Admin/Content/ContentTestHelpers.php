<?php

/*
| Helpers shared by the Website Content feature tests (required from each test file –
| tests/Pest.php is shared with the other modules and intentionally left untouched).
*/

use App\Enums\PageType;
use App\Models\Agency;
use App\Models\MediaAsset;
use App\Models\PageSection;
use App\Models\WebsitePage;
use App\Tenancy\TenantContext;
use Illuminate\Testing\TestResponse;

if (! function_exists('contentUrl')) {
    /** Dashboard URL of an agency-scoped content route, e.g. contentUrl($agency, 'pages/3/publish'). */
    function contentUrl(Agency $agency, string $path = ''): string
    {
        return adminUrl('agencies/'.$agency->id.($path === '' ? '' : '/'.ltrim($path, '/')));
    }

    /**
     * GET a page of the PUBLIC website. The tenant context a site request boots is dropped again
     * afterwards, so the dashboard requests that follow in the same test run without it (as in production).
     */
    function contentSite(Agency $agency, string $path = '/'): TestResponse
    {
        $response = test()->get(tenantUrl($agency, $path));
        app(TenantContext::class)->forget();

        return $response;
    }

    /** GET the dashboard's draft preview of a site path. */
    function contentPreview(Agency $agency, string $path = ''): TestResponse
    {
        $response = test()->get(contentUrl($agency, 'preview'.($path === '' ? '' : '/'.ltrim($path, '/'))));
        app(TenantContext::class)->forget();

        return $response;
    }

    function contentPage(Agency $agency, string $slug = ''): WebsitePage
    {
        return WebsitePage::query()->withoutGlobalScopes()->where('agency_id', $agency->id)->where('slug', $slug)->whereNull('deleted_at')->sole();
    }

    function contentHome(Agency $agency): WebsitePage
    {
        return WebsitePage::query()->withoutGlobalScopes()->where('agency_id', $agency->id)->where('type', PageType::Home)->sole();
    }

    /** The first draft section of the given type on a page. */
    function contentSection(WebsitePage $page, string $type): PageSection
    {
        return PageSection::query()->withoutGlobalScopes()->where('website_page_id', $page->id)->where('type', $type)->orderBy('sort_order')->firstOrFail();
    }

    /** @return list<int> the page's draft section ids in display order */
    function contentOrder(WebsitePage $page): array
    {
        return PageSection::query()->withoutGlobalScopes()->where('website_page_id', $page->id)->orderBy('sort_order')->orderBy('id')->pluck('id')->all();
    }

    /** An image in the media library: owned by the agency, or shared with every agency when null. */
    function contentImage(?Agency $agency = null, string $kind = 'image'): MediaAsset
    {
        $name = 'content-'.uniqid().'.jpg';

        return MediaAsset::create([
            'agency_id' => $agency?->id, 'disk' => 'public', 'path' => 'media/test/'.$name, 'filename' => $name,
            'mime_type' => $kind === 'image' ? 'image/jpeg' : 'video/mp4', 'kind' => $kind, 'size' => 1200, 'width' => 1600, 'height' => 900, 'folder' => 'general',
        ]);
    }

    /**
     * Two generated agencies selling different destinations.
     *
     * @return array{0: Agency, 1: Agency}
     */
    function contentAgencies(): array
    {
        return [
            makeAgency(['name' => 'Royal Horizon Travels', 'destination_ids' => [makeDestination('Dubai')->id]]),
            makeAgency(['name' => 'Bluewave Holidays', 'destination_ids' => [makeDestination('Bali')->id], 'theme' => 'nova-travel']),
        ];
    }
}
