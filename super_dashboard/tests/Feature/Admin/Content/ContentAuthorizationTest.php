<?php

use App\Models\PageSection;
use App\Models\WebsitePage;

require_once __DIR__.'/ContentTestHelpers.php';

/** Every content route as [method, path, payload] for the given agency / page / section ids. */
function contentRoutes(int $page, int $section): array
{
    return [
        ['get', 'builder', []],
        ['get', 'pages', []],
        ['post', 'pages', ['title' => 'New page']],
        ['put', "pages/$page", ['title' => 'Renamed', 'show_in_sitemap' => true]],
        ['delete', "pages/$page", []],
        ['post', "pages/$page/publish", []],
        ['post', "pages/$page/unpublish", []],
        ['post', "pages/$page/discard", []],
        ['post', "pages/$page/duplicate", []],
        ['get', "pages/$page/builder", []],
        ['post', "pages/$page/sections", ['type' => 'faqs']],
        ['put', "pages/$page/sections/reorder", ['ids' => [$section]]],
        ['put', "pages/$page/sections/$section", ['data' => ['heading' => 'Changed']]],
        ['patch', "pages/$page/sections/$section", ['is_visible' => false]],
        ['post', "pages/$page/sections/$section/duplicate", []],
        ['delete', "pages/$page/sections/$section", []],
        ['get', 'menus', []],
        ['put', 'menus/header', ['items' => []]],
        ['get', 'seo', []],
        ['put', 'seo', ['use_title_suffix' => true, 'robots' => 'noindex,nofollow', 'package_indexing' => 'none']],
        ['patch', "seo/pages/$page", ['seo_title' => 'Changed']],
    ];
}

/** A fingerprint of everything the content modules can change for an agency. */
function contentFingerprint($agency): string
{
    return md5(json_encode([
        WebsitePage::withTrashed()->where('agency_id', $agency->id)->orderBy('id')->get()->map->only(['id', 'title', 'slug', 'status', 'seo_title', 'deleted_at', 'has_unpublished_changes'])->all(),
        PageSection::where('agency_id', $agency->id)->orderBy('id')->get()->map->only(['id', 'sort_order', 'data', 'is_visible'])->all(),
        $agency->menus()->with('items')->get()->map(fn ($menu) => $menu->items->pluck('label'))->all(),
        $agency->settings()->first()->only(['robots', 'package_indexing', 'seo_title']),
    ]));
}

it('redirects guests to the login page', function () {
    $agency = makeAgency();
    $about = contentPage($agency, 'about');

    foreach (contentRoutes($about->id, contentOrder($about)[0]) as [$method, $path, $payload]) {
        $this->{$method}(contentUrl($agency, $path), $payload)->assertRedirect(route('login'));
    }
});

it('forbids a restricted admin who is not assigned to the agency', function () {
    [$agency, $other] = contentAgencies();
    $about = contentPage($agency, 'about');
    $manager = restrictedAdmin([$other]); // has content.manage + seo.manage, but for another agency only
    $before = contentFingerprint($agency);

    foreach (contentRoutes($about->id, contentOrder($about)[0]) as [$method, $path, $payload]) {
        $this->actingAs($manager)->{$method}(contentUrl($agency, $path), $payload)->assertForbidden();
        $this->actingAs($manager)->json($method, contentUrl($agency, $path), $payload)->assertForbidden();
    }

    expect(contentFingerprint($agency))->toBe($before);

    // The same user can work on the agency they are assigned to.
    $theirs = contentPage($other, 'about');
    $this->actingAs($manager)->get(contentUrl($other, 'pages'))->assertOk();
    $this->actingAs($manager)->get(contentUrl($other, 'builder'))->assertOk();
    $this->actingAs($manager)->get(contentUrl($other, 'seo'))->assertOk();
    $this->actingAs($manager)->patchJson(contentUrl($other, "pages/{$theirs->id}/sections/".contentOrder($theirs)[0]), ['is_visible' => false])->assertOk();
    $this->actingAs($manager)->post(contentUrl($other, "pages/{$theirs->id}/publish"))->assertRedirect()->assertSessionHas('success');
});

it('requires the module permission even for an assigned agency', function () {
    $agency = makeAgency();
    $about = contentPage($agency, 'about');
    $section = contentOrder($about)[0];
    $before = contentFingerprint($agency);

    $viewer = restrictedAdmin([$agency], ['agencies.view', 'leads.view']);
    foreach (contentRoutes($about->id, $section) as [$method, $path, $payload]) {
        $this->actingAs($viewer)->{$method}(contentUrl($agency, $path), $payload)->assertForbidden();
    }

    // SEO and content are separate permissions.
    $seo = restrictedAdmin([$agency], ['agencies.view', 'seo.manage']);
    $this->actingAs($seo)->get(contentUrl($agency, 'seo'))->assertOk()->assertInertia(fn ($page) => $page->where('canEditPages', false));
    $this->actingAs($seo)->get(contentUrl($agency, 'pages'))->assertForbidden();
    $this->actingAs($seo)->get(contentUrl($agency, 'builder'))->assertForbidden();
    $this->actingAs($seo)->put(contentUrl($agency, 'menus/header'), ['items' => []])->assertForbidden();
    $this->actingAs($seo)->putJson(contentUrl($agency, "pages/{$about->id}/sections/$section"), ['data' => []])->assertForbidden();

    $editor = restrictedAdmin([$agency], ['agencies.view', 'content.manage']);
    $this->actingAs($editor)->get(contentUrl($agency, 'pages'))->assertOk();
    $this->actingAs($editor)->get(contentUrl($agency, 'seo'))->assertForbidden();
    $this->actingAs($editor)->put(contentUrl($agency, 'seo'), ['use_title_suffix' => true, 'robots' => 'noindex,nofollow', 'package_indexing' => 'none'])->assertForbidden();
    $this->actingAs($editor)->patch(contentUrl($agency, "seo/pages/{$about->id}"), ['seo_title' => 'Changed'])->assertForbidden();

    expect(contentFingerprint($agency))->toBe($before);
});

it('answers 404 for a page or section that belongs to another agency', function () {
    [$agency, $other] = contentAgencies();
    $admin = superAdmin();

    $foreignPage = contentPage($other, 'about');
    $foreignSection = contentOrder($foreignPage)[0];
    $ownPage = contentPage($agency, 'about');
    $ownSection = contentOrder($ownPage)[0];
    $before = contentFingerprint($other);

    // Another agency's page under this agency's URL.
    foreach (contentRoutes($foreignPage->id, $foreignSection) as [$method, $path, $payload]) {
        if (str_contains($path, (string) $foreignPage->id)) {
            $this->actingAs($admin)->{$method}(contentUrl($agency, $path), $payload)->assertNotFound();
        }
    }

    // This agency's page with another agency's section, and a section of a different page of the same agency.
    $otherOwnSection = contentOrder(contentPage($agency, 'contact'))[0];

    foreach ([$foreignSection, $otherOwnSection, 999999] as $section) {
        $this->actingAs($admin)->putJson(contentUrl($agency, "pages/{$ownPage->id}/sections/$section"), ['data' => ['heading' => 'x']])->assertNotFound();
        $this->actingAs($admin)->patchJson(contentUrl($agency, "pages/{$ownPage->id}/sections/$section"), ['is_visible' => false])->assertNotFound();
        $this->actingAs($admin)->postJson(contentUrl($agency, "pages/{$ownPage->id}/sections/$section/duplicate"))->assertNotFound();
        $this->actingAs($admin)->deleteJson(contentUrl($agency, "pages/{$ownPage->id}/sections/$section"))->assertNotFound();
    }

    // A restricted admin of agency A cannot reach agency B's page through A's URL either.
    $manager = restrictedAdmin([$agency]);
    $this->actingAs($manager)->post(contentUrl($agency, "pages/{$foreignPage->id}/publish"))->assertNotFound();
    $this->actingAs($manager)->putJson(contentUrl($agency, "pages/{$ownPage->id}/sections/$foreignSection"), ['data' => []])->assertNotFound();

    expect(contentFingerprint($other))->toBe($before)
        ->and(PageSection::find($ownSection))->not->toBeNull();
});
