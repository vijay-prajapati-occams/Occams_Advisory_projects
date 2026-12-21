<?php

use App\Enums\PageStatus;
use App\Enums\PageType;
use App\Models\NavigationItem;
use App\Models\PageSection;
use App\Models\WebsitePage;

require_once __DIR__.'/ContentTestHelpers.php';

it('lists the agency’s pages with search, filters and sorting', function () {
    [$agency, $other] = contentAgencies();
    $admin = superAdmin();

    $this->actingAs($admin)->get(contentUrl($agency, 'pages'))->assertOk()
        ->assertInertia(fn ($page) => $page->component('Pages/Index')
            ->where('agency.id', $agency->id)
            ->has('pages.data', 8)
            ->where('pages.data.0.path', '/')
            ->where('pages.data.0.is_system', true)
            ->where('counts.total', 8)->where('counts.published', 5)->where('counts.draft', 3)->where('counts.review', 3)->where('counts.changes', 0)
            ->where('pages.data', fn ($rows) => collect($rows)->every(fn ($row) => str_contains($row['preview_url'], "/agencies/{$agency->id}/preview"))));

    $this->actingAs($admin)->get(contentUrl($agency, 'pages?search=polic'))
        ->assertInertia(fn ($page) => $page->has('pages.data', 2)->where('filters.search', 'polic'));

    $this->actingAs($admin)->get(contentUrl($agency, 'pages?type=legal&status=draft&sort=title&direction=desc'))
        ->assertInertia(fn ($page) => $page->has('pages.data', 3)->where('pages.data.0.title', 'Terms & Conditions')->where('pages.data.0.requires_review', true));

    $this->actingAs($admin)->get(contentUrl($agency, 'pages?state=review'))->assertInertia(fn ($page) => $page->has('pages.data', 3));

    // Unpublished changes show up once a published page's draft is edited.
    $about = contentPage($agency, 'about');
    $this->actingAs($admin)->patchJson(contentUrl($agency, "pages/{$about->id}/sections/".contentOrder($about)[0]), ['is_visible' => false])->assertOk();

    $this->actingAs($admin)->get(contentUrl($agency, 'pages?state=changes'))
        ->assertInertia(fn ($page) => $page->has('pages.data', 1)->where('pages.data.0.id', $about->id)->where('pages.data.0.can_discard', true)->where('counts.changes', 1));

    // Sorting on anything but the whitelist falls back to the default order instead of failing.
    $this->actingAs($admin)->get(contentUrl($agency, 'pages?sort=published_sections;drop'))->assertOk()
        ->assertInertia(fn ($page) => $page->where('pages.data.0.path', '/'));
});

it('creates a custom page as a draft that only goes live when published', function () {
    $agency = makeAgency();
    $admin = superAdmin();

    $response = $this->actingAs($admin)->post(contentUrl($agency, 'pages'), ['title' => 'Group <b>Tours</b>', 'slug' => '']);

    $page = contentPage($agency, 'group-tours');
    $response->assertRedirect(route('admin.agencies.pages.builder', [$agency, $page]));

    expect($page->title)->toBe('Group Tours')
        ->and($page->type)->toBe(PageType::Custom)
        ->and($page->status)->toBe(PageStatus::Draft)
        ->and($page->is_system)->toBeFalse()
        ->and($page->published_sections)->toBeNull()
        ->and(PageSection::where('website_page_id', $page->id)->pluck('type')->map->value->all())->toBe(['rich_text']);

    contentSite($agency, '/group-tours')->assertNotFound();
    $this->actingAs($admin);
    contentPreview($agency, 'group-tours')->assertOk()->assertSee('Group Tours');

    $this->actingAs($admin)->post(contentUrl($agency, "pages/{$page->id}/publish"))->assertRedirect()->assertSessionHas('success');
    contentSite($agency, '/group-tours')->assertOk()->assertSee('Group Tours');
    contentSite($agency, '/sitemap.xml')->assertOk()->assertSee('/group-tours');

    // Unpublish takes it offline again without losing the content.
    $this->actingAs($admin)->post(contentUrl($agency, "pages/{$page->id}/unpublish"))->assertRedirect()->assertSessionHas('success');
    contentSite($agency, '/group-tours')->assertNotFound();
    expect(contentOrder($page))->toHaveCount(1);
});

it('rejects reserved page addresses', function (string $slug) {
    $agency = makeAgency();

    $this->actingAs(superAdmin())->post(contentUrl($agency, 'pages'), ['title' => 'Something', 'slug' => $slug])
        ->assertSessionHasErrors('slug');

    expect(WebsitePage::where('agency_id', $agency->id)->count())->toBe(8);
})->with(['admin', 'login', 'logout', 'packages', 'inquiry', 'sitemap.xml', 'robots.txt', 'storage', 'build', 'up', 'api', 'ADMIN', '/login/']);

it('rejects malformed and duplicate page addresses', function () {
    [$agency, $other] = contentAgencies();
    $admin = superAdmin();

    foreach (['about', 'two words', 'nested/path', 'trailing-', 'dots.html', '<script>'] as $slug) {
        $this->actingAs($admin)->post(contentUrl($agency, 'pages'), ['title' => 'Something', 'slug' => $slug])->assertSessionHasErrors('slug');
    }

    // A title that would produce a reserved address is caught as well.
    $this->actingAs($admin)->post(contentUrl($agency, 'pages'), ['title' => 'Packages'])->assertSessionHasErrors('slug');
    $this->actingAs($admin)->post(contentUrl($agency, 'pages'), ['title' => '', 'slug' => 'ok'])->assertSessionHasErrors('title');

    // The same address is fine on another agency's website.
    $this->actingAs($admin)->post(contentUrl($agency, 'pages'), ['title' => 'Visa help', 'slug' => 'visa-help'])->assertSessionHasNoErrors();
    $this->actingAs($admin)->post(contentUrl($other, 'pages'), ['title' => 'Visa help', 'slug' => 'visa-help'])->assertSessionHasNoErrors();
    $this->actingAs($admin)->post(contentUrl($agency, 'pages'), ['title' => 'Visa help again', 'slug' => 'visa-help'])->assertSessionHasErrors('slug');
});

it('saves page settings, keeps system addresses and validates custom ones', function () {
    [$agency, $other] = contentAgencies();
    $admin = superAdmin();
    $about = contentPage($agency, 'about');
    $image = contentImage($agency);
    $version = $agency->fresh()->content_version;

    $this->actingAs($admin)->put(contentUrl($agency, "pages/{$about->id}"), [
        'title' => 'Our story', 'slug' => 'hijacked', 'show_in_sitemap' => false,
        'seo_title' => ' Dubai specialists <i>since day one</i> ', 'seo_description' => 'Who we are.', 'seo_robots' => 'noindex,follow', 'og_media_id' => $image->id,
    ])->assertRedirect()->assertSessionHasNoErrors();

    $about->refresh();
    expect($about->slug)->toBe('about')               // system pages keep their address
        ->and($about->title)->toBe('Our story')
        ->and($about->show_in_sitemap)->toBeFalse()
        ->and($about->seo_title)->toBe('Dubai specialists since day one')
        ->and($about->seo_robots)->toBe('noindex,follow')
        ->and($about->og_media_id)->toBe($image->id)
        ->and($agency->fresh()->content_version)->toBeGreaterThan($version);

    $this->actingAs($admin)->put(contentUrl($agency, "pages/{$about->id}"), ['title' => 'Our story', 'show_in_sitemap' => true, 'seo_robots' => 'index,archive', 'og_media_id' => contentImage($other)->id])
        ->assertSessionHasErrors(['seo_robots', 'og_media_id']);

    // Custom pages may move – but not onto a reserved or taken address.
    $this->actingAs($admin)->post(contentUrl($agency, 'pages'), ['title' => 'Visa help']);
    $custom = contentPage($agency, 'visa-help');
    $payload = ['title' => 'Visa help', 'show_in_sitemap' => true];

    $this->actingAs($admin)->put(contentUrl($agency, "pages/{$custom->id}"), [...$payload, 'slug' => 'api'])->assertSessionHasErrors('slug');
    $this->actingAs($admin)->put(contentUrl($agency, "pages/{$custom->id}"), [...$payload, 'slug' => 'contact'])->assertSessionHasErrors('slug');
    $this->actingAs($admin)->put(contentUrl($agency, "pages/{$custom->id}"), [...$payload, 'slug' => 'visa-help'])->assertSessionHasNoErrors();
    $this->actingAs($admin)->put(contentUrl($agency, "pages/{$custom->id}"), [...$payload, 'slug' => 'Visa-Support'])->assertSessionHasNoErrors();

    expect($custom->fresh()->slug)->toBe('visa-support');
});

it('duplicates a page as a new draft with its own address', function () {
    $agency = makeAgency();
    $admin = superAdmin();
    $about = contentPage($agency, 'about');

    $this->actingAs($admin)->post(contentUrl($agency, "pages/{$about->id}/duplicate"))->assertRedirect()->assertSessionHas('success');
    $this->actingAs($admin)->post(contentUrl($agency, "pages/{$about->id}/duplicate"))->assertRedirect();
    $this->actingAs($admin)->post(contentUrl($agency, 'pages/'.contentHome($agency)->id.'/duplicate'))->assertRedirect();

    $copy = contentPage($agency, 'about-copy');
    $types = fn (WebsitePage $page) => PageSection::where('website_page_id', $page->id)->orderBy('sort_order')->get()->map(fn ($s) => [$s->type->value, $s->data])->all();

    expect($copy->title)->toBe('About Us (copy)')
        ->and($copy->status)->toBe(PageStatus::Draft)
        ->and($copy->type)->toBe(PageType::Custom)
        ->and($copy->is_system)->toBeFalse()
        ->and($copy->published_sections)->toBeNull()
        ->and($copy->has_unpublished_changes)->toBeFalse()
        ->and($types($copy))->toEqual($types($about))
        ->and(contentPage($agency, 'about-copy-2')->status)->toBe(PageStatus::Draft)
        ->and(contentPage($agency, 'home-copy')->type)->toBe(PageType::Custom);

    // The copy is independent and not public.
    contentSite($agency, '/about-copy')->assertNotFound();
    $this->actingAs($admin)->deleteJson(contentUrl($agency, "pages/{$copy->id}/sections/".contentOrder($copy)[0]))->assertOk();
    expect(contentOrder($about))->toHaveCount(5);

    // A copied legal placeholder still needs a review.
    $this->actingAs($admin)->post(contentUrl($agency, 'pages/'.contentPage($agency, 'privacy-policy')->id.'/duplicate'));
    expect(contentPage($agency, 'privacy-policy-copy')->requires_review)->toBeTrue();
});

it('deletes custom pages only, releasing their address and menu links', function () {
    $agency = makeAgency();
    $admin = superAdmin();

    $this->actingAs($admin)->post(contentUrl($agency, 'pages'), ['title' => 'Visa help']);
    $custom = contentPage($agency, 'visa-help');
    $this->actingAs($admin)->post(contentUrl($agency, "pages/{$custom->id}/publish"));

    $this->actingAs($admin)->put(contentUrl($agency, 'menus/footer'), ['items' => [
        ['label' => 'Home', 'type' => 'page', 'website_page_id' => contentHome($agency)->id],
        ['label' => 'Visa help', 'type' => 'page', 'website_page_id' => $custom->id],
    ]])->assertSessionHasNoErrors();
    contentSite($agency)->assertSee('Visa help');

    $this->actingAs($admin)->delete(contentUrl($agency, "pages/{$custom->id}"))
        ->assertRedirect(route('admin.agencies.pages.index', $agency))->assertSessionHas('success');

    expect(WebsitePage::find($custom->id))->toBeNull()
        ->and(WebsitePage::withTrashed()->find($custom->id)->trashed())->toBeTrue()
        ->and(NavigationItem::where('website_page_id', $custom->id)->exists())->toBeFalse();

    contentSite($agency, '/visa-help')->assertNotFound();
    contentSite($agency)->assertOk()->assertDontSee('Visa help');
    $this->actingAs($admin)->get(contentUrl($agency, "pages/{$custom->id}/builder"))->assertNotFound();

    // The address can be used again.
    $this->actingAs($admin)->post(contentUrl($agency, 'pages'), ['title' => 'Visa help'])->assertSessionHasNoErrors();
    expect(contentPage($agency, 'visa-help')->id)->not->toBe($custom->id);

    // System pages cannot be deleted.
    $about = contentPage($agency, 'about');
    $this->actingAs($admin)->delete(contentUrl($agency, "pages/{$about->id}"))->assertRedirect()->assertSessionHas('error');
    expect(WebsitePage::find($about->id))->not->toBeNull();
    contentSite($agency, '/about')->assertOk();
});

it('never unpublishes the homepage of a live website', function () {
    $agency = makeAgency();
    $admin = superAdmin();
    $home = contentHome($agency);

    $this->actingAs($admin)->post(contentUrl($agency, "pages/{$home->id}/unpublish"))->assertRedirect()->assertSessionHas('error');
    expect($home->fresh()->isPublished())->toBeTrue();
    contentSite($agency)->assertOk();

    $about = contentPage($agency, 'about');
    $this->actingAs($admin)->post(contentUrl($agency, "pages/{$about->id}/unpublish"))->assertRedirect()->assertSessionHas('success');
    contentSite($agency, '/about')->assertNotFound();
    contentSite($agency)->assertOk()->assertDontSee('href="'.tenantUrl($agency, '/about').'"', false);
});
