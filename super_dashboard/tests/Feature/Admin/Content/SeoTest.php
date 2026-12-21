<?php

use App\Models\AgencySettings;

require_once __DIR__.'/ContentTestHelpers.php';

function seoPayload(array $overrides = []): array
{
    return [
        'seo_title' => 'Dubai holidays, privately planned',
        'use_title_suffix' => true,
        'seo_title_suffix' => 'RH Travels',
        'seo_description' => 'Tailor-made Dubai journeys with a local team on the ground.',
        'og_media_id' => null,
        'robots' => 'index,follow',
        'package_indexing' => 'customised_only',
        'robots_txt_extra' => null,
        ...$overrides,
    ];
}

it('shows the SEO settings, the indexing state and every page', function () {
    $agency = makeAgency(['is_demo' => true]);

    $this->actingAs(superAdmin())->get(contentUrl($agency, 'seo'))->assertOk()
        ->assertInertia(fn ($page) => $page->component('Seo/Edit')
            ->where('settings.package_indexing', 'customised_only')
            ->where('settings.robots', 'index,follow')
            ->where('settings.use_title_suffix', true)
            ->where('site.is_demo', true)->where('site.is_published', true)->where('site.indexable', false)
            ->where('site.sitemap_url', tenantUrl($agency, '/sitemap.xml'))
            ->where('packages.total', 3)->where('packages.customised', 0)
            ->has('pages', 8)->where('pages.0.is_home', true)
            ->has('robotsOptions', 4));

    // Demo sites are noindex whatever the settings say.
    contentSite($agency)->assertSee('<meta name="robots" content="noindex,nofollow">', false);
});

it('applies site-wide SEO settings to the public title, description and robots tag', function () {
    $agency = makeAgency();
    $admin = superAdmin();
    $image = contentImage($agency);
    $version = $agency->fresh()->content_version;

    $this->actingAs($admin)->put(contentUrl($agency, 'seo'), seoPayload(['og_media_id' => $image->id, 'seo_title' => ' Dubai holidays, <b>privately</b> planned ']))
        ->assertRedirect()->assertSessionHasNoErrors()->assertSessionHas('success');

    expect($agency->fresh()->content_version)->toBeGreaterThan($version)
        ->and(AgencySettings::where('agency_id', $agency->id)->sole()->seo_title)->toBe('Dubai holidays, privately planned');

    contentSite($agency)->assertOk()
        ->assertSee('<title>Dubai holidays, privately planned | RH Travels</title>', false)
        ->assertSee('<meta name="description" content="Tailor-made Dubai journeys with a local team on the ground.">', false)
        ->assertSee('<meta name="robots" content="index,follow">', false)
        ->assertSee('property="og:image"', false);

    contentSite($agency, '/about')->assertSee('<title>About Us | RH Travels</title>', false)
        ->assertSee('content="Tailor-made Dubai journeys with a local team on the ground."', false);

    // Suffix switched off, site default set to noindex.
    $this->actingAs($admin)->put(contentUrl($agency, 'seo'), seoPayload(['use_title_suffix' => false, 'robots' => 'noindex,follow']))->assertSessionHasNoErrors();

    contentSite($agency, '/about')->assertSee('<title>About Us</title>', false)->assertSee('<meta name="robots" content="noindex,follow">', false);

    // Suffix on but left empty: the agency name is used.
    $this->actingAs($admin)->put(contentUrl($agency, 'seo'), seoPayload(['seo_title_suffix' => '', 'seo_title' => '']))->assertSessionHasNoErrors();

    contentSite($agency, '/about')->assertSee('<title>About Us | Royal Horizon Travels</title>', false);
    $this->actingAs($admin)->get(contentUrl($agency, 'seo'))
        ->assertInertia(fn ($page) => $page->where('settings.use_title_suffix', true)->where('settings.seo_title_suffix', null)->where('settings.seo_title', null));
});

it('applies the package indexing policy and extra robots.txt lines', function () {
    $agency = makeAgency();
    $admin = superAdmin();
    $slug = 'dubai-package-1';

    // Default policy: shared catalogue text is not indexable.
    contentSite($agency, "/packages/$slug")->assertOk()->assertSee('<meta name="robots" content="noindex,follow">', false);
    contentSite($agency, '/sitemap.xml')->assertDontSee("/packages/$slug");

    $this->actingAs($admin)->put(contentUrl($agency, 'seo'), seoPayload([
        'package_indexing' => 'all',
        'robots_txt_extra' => "User-agent: GPTBot\r\nDisallow: /\r\n\r\n  # campaign pages  \nDisallow: /internal-offer",
    ]))->assertSessionHasNoErrors();

    contentSite($agency, "/packages/$slug")->assertSee('<meta name="robots" content="index,follow">', false);
    contentSite($agency, '/sitemap.xml')->assertSee("/packages/$slug");
    contentSite($agency, '/robots.txt')->assertOk()
        ->assertSee("User-agent: GPTBot\nDisallow: /\n# campaign pages\nDisallow: /internal-offer", false)
        ->assertSee('Sitemap: ', false);

    $this->actingAs($admin)->put(contentUrl($agency, 'seo'), seoPayload(['package_indexing' => 'none']))->assertSessionHasNoErrors();
    contentSite($agency, "/packages/$slug")->assertSee('<meta name="robots" content="noindex,follow">', false);
    contentSite($agency, '/robots.txt')->assertDontSee('GPTBot');
});

it('rejects invalid SEO settings', function () {
    [$agency, $other] = contentAgencies();
    $admin = superAdmin();
    $before = AgencySettings::where('agency_id', $agency->id)->sole()->only(['seo_title', 'robots', 'package_indexing', 'robots_txt_extra', 'og_media_id']);

    $this->actingAs($admin)->put(contentUrl($agency, 'seo'), seoPayload([
        'seo_title' => str_repeat('t', 121),
        'seo_description' => str_repeat('d', 321),
        'robots' => 'index,archive',
        'package_indexing' => 'everything',
        'og_media_id' => contentImage($other)->id,
        'robots_txt_extra' => "Disallow: /ok\n<script>alert(1)</script>",
    ]))->assertSessionHasErrors(['seo_title', 'seo_description', 'robots', 'package_indexing', 'og_media_id', 'robots_txt_extra']);

    $this->actingAs($admin)->put(contentUrl($agency, 'seo'), seoPayload(['robots_txt_extra' => 'Redirect: https://evil.example']))->assertSessionHasErrors('robots_txt_extra');
    $this->actingAs($admin)->put(contentUrl($agency, 'seo'), seoPayload(['og_media_id' => contentImage($agency, 'video')->id]))->assertSessionHasErrors('og_media_id');

    expect(AgencySettings::where('agency_id', $agency->id)->sole()->only(array_keys($before)))->toBe($before);
});

it('edits a page’s search title, description and robots rule inline', function () {
    $agency = makeAgency();
    $admin = superAdmin();
    $about = contentPage($agency, 'about');

    $this->actingAs($admin)->patch(contentUrl($agency, "seo/pages/{$about->id}"), [
        'seo_title' => 'Meet the Dubai specialists',
        'seo_description' => 'A small team that <em>lives</em> in Dubai.',
        'seo_robots' => 'noindex,follow',
        'title' => 'Hijacked title', 'slug' => 'hijacked', 'status' => 'draft',
    ])->assertRedirect()->assertSessionHasNoErrors()->assertSessionHas('success');

    $about->refresh();
    expect($about->title)->toBe('About Us')->and($about->slug)->toBe('about')->and($about->isPublished())->toBeTrue()
        ->and($about->seo_description)->toBe('A small team that lives in Dubai.');

    contentSite($agency, '/about')->assertOk()
        ->assertSee('<title>Meet the Dubai specialists | Royal Horizon Travels</title>', false)
        ->assertSee('<meta name="description" content="A small team that lives in Dubai.">', false)
        ->assertSee('<meta name="robots" content="noindex,follow">', false);
    contentSite($agency, '/sitemap.xml')->assertDontSee(tenantUrl($agency, '/about'));

    // Clearing the fields returns the page to the site defaults.
    $this->actingAs($admin)->patch(contentUrl($agency, "seo/pages/{$about->id}"), ['seo_title' => '', 'seo_description' => '', 'seo_robots' => null])->assertSessionHasNoErrors();
    contentSite($agency, '/about')->assertSee('<title>About Us | Royal Horizon Travels</title>', false)->assertSee('<meta name="robots" content="index,follow">', false);

    $this->actingAs($admin)->patch(contentUrl($agency, "seo/pages/{$about->id}"), ['seo_robots' => 'all'])->assertSessionHasErrors('seo_robots');
});
