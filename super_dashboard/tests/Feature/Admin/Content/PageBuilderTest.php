<?php

use App\Models\AgencyPackage;
use App\Models\PageSection;

require_once __DIR__.'/ContentTestHelpers.php';

it('opens the builder on the homepage with the full section schema', function () {
    $agency = makeAgency();
    $home = contentHome($agency);

    $this->actingAs(superAdmin())->get(contentUrl($agency, 'builder'))->assertOk()
        ->assertInertia(fn ($page) => $page->component('Builder/Edit')
            ->where('agency.id', $agency->id)
            ->where('page.id', $home->id)
            ->where('page.is_home', true)
            ->where('page.status', 'published')
            ->where('page.has_unpublished_changes', false)
            ->has('definitions', 19)
            ->has('definitions.0.fields')
            ->has('sections', count(contentOrder($home)))
            ->where('sections.0.type', 'hero_slider')
            ->has('options.packages', AgencyPackage::where('agency_id', $agency->id)->count())
            ->has('options.destinations', 1)
            ->has('pages', 8));
});

it('uses one builder address per page', function () {
    $agency = makeAgency();
    $admin = superAdmin();

    $this->actingAs($admin)->get(contentUrl($agency, 'pages/'.contentHome($agency)->id.'/builder'))
        ->assertRedirect(route('admin.agencies.builder.home', $agency));

    $about = contentPage($agency, 'about');
    $this->actingAs($admin)->get(contentUrl($agency, "pages/{$about->id}/builder"))->assertOk()
        ->assertInertia(fn ($page) => $page->component('Builder/Edit')->where('page.id', $about->id)->where('page.is_home', false));
});

it('adds a section with schema defaults right after the chosen section', function () {
    $agency = makeAgency();
    $home = contentHome($agency);
    $order = contentOrder($home);

    $response = $this->actingAs(superAdmin())->postJson(contentUrl($agency, "pages/{$home->id}/sections"), ['type' => 'faqs', 'after' => $order[0]])
        ->assertCreated()
        ->assertJsonPath('section.type', 'faqs')
        ->assertJsonPath('section.data.heading', 'Frequently asked questions')
        ->assertJsonPath('section.data.items', [])
        ->assertJsonPath('section.is_visible', true)
        ->assertJsonPath('page.has_unpublished_changes', true);

    $newId = $response->json('section.id');

    expect(contentOrder($home))->toBe([$order[0], $newId, ...array_slice($order, 1)])
        ->and($response->json('order'))->toBe(contentOrder($home));

    $this->actingAs(superAdmin())->postJson(contentUrl($agency, "pages/{$home->id}/sections"), ['type' => 'not_a_section'])
        ->assertStatus(422)->assertJsonValidationErrors('type');
});

it('saves section content through the schema: unknown keys and markup are stripped', function () {
    $agency = makeAgency();
    $home = contentHome($agency);
    $section = contentSection($home, 'call_to_action');

    $this->actingAs(superAdmin())->putJson(contentUrl($agency, "pages/{$home->id}/sections/{$section->id}"), ['data' => [
        'eyebrow' => 'Limited <b>offer</b>',
        'heading' => 'Plan <script>alert(1)</script>your <em>Dubai</em> escape',
        'subheading' => "Line one\n<img src=x onerror=alert(1)>Line two",
        'cta_label' => 'Start',
        'cta_url' => '/contact',
        'secondary_label' => '',
        'secondary_url' => 'https://example.com/brochure',
        'onload' => 'alert(1)',
        '__proto__' => ['polluted' => true],
        'html' => '<iframe src="https://evil.example"></iframe>',
    ]])->assertOk()->assertJsonPath('page.has_unpublished_changes', true);

    $data = $section->fresh()->data;

    expect($data['heading'])->toBe('Plan alert(1)your Dubai escape')
        ->and($data['eyebrow'])->toBe('Limited offer')
        ->and($data['subheading'])->not->toContain('<')
        ->and($data['secondary_label'])->toBe('')
        ->and($data['secondary_url'])->toBe('https://example.com/brochure')
        ->and($data)->not->toHaveKeys(['onload', '__proto__', 'html'])
        ->and(json_encode($data))->not->toContain('<script')->not->toContain('<iframe')->not->toContain('onerror');
});

it('sanitises rich text and keeps a cleared field empty instead of restoring its default', function () {
    $agency = makeAgency();
    $about = contentPage($agency, 'about');
    $section = contentSection($about, 'about_us');

    $this->actingAs(superAdmin())->putJson(contentUrl($agency, "pages/{$about->id}/sections/{$section->id}"), ['data' => [
        ...$section->data,
        'heading' => '', // the schema default is "About us"
        'body' => '<p onclick="steal()">Hello <strong>world</strong></p><script>alert(1)</script><a href="javascript:alert(1)">x</a><iframe src="//evil"></iframe>',
        'points' => [['text' => 'Local <i>experts</i>'], ['text' => 'Fair prices', 'extra' => 'dropped']],
    ]])->assertOk();

    $data = $section->fresh()->data;

    expect($data['heading'])->toBe('')
        ->and($data['body'])->toContain('<strong>world</strong>')
        ->and($data['body'])->not->toContain('script')->not->toContain('onclick')->not->toContain('javascript:')->not->toContain('iframe')
        ->and($data['points'])->toBe([['text' => 'Local experts'], ['text' => 'Fair prices']]);
});

it('rejects unsafe links and invalid values with per-field errors, including nested repeater paths', function () {
    $agency = makeAgency();
    $home = contentHome($agency);
    $hero = contentSection($home, 'hero_slider');
    $before = $hero->data;

    $this->actingAs(superAdmin())->putJson(contentUrl($agency, "pages/{$home->id}/sections/{$hero->id}"), ['data' => [
        'slides' => [
            ['heading' => 'Fine', 'cta_url' => '/packages'],
            ['heading' => str_repeat('x', 121), 'cta_url' => 'javascript:alert(document.cookie)'],
        ],
        'autoplay' => 'maybe',
        'interval' => 99,
        'overlay' => 'neon',
    ]])->assertStatus(422)->assertJsonValidationErrors([
        'data.slides.1.cta_url', 'data.slides.1.heading', 'data.autoplay', 'data.interval', 'data.overlay',
    ])->assertJsonMissingValidationErrors(['data.slides.0.cta_url']);

    // An empty slide list violates the schema minimum.
    $this->actingAs(superAdmin())->putJson(contentUrl($agency, "pages/{$home->id}/sections/{$hero->id}"), ['data' => ['slides' => []]])
        ->assertStatus(422)->assertJsonValidationErrors('data.slides');

    // Protocol-relative and data: links are no better than javascript:.
    foreach (['//evil.example/x', 'data:text/html,<script>alert(1)</script>', ' javascript:alert(1)'] as $url) {
        $this->actingAs(superAdmin())->putJson(contentUrl($agency, "pages/{$home->id}/sections/{$hero->id}"), ['data' => ['slides' => [['heading' => 'A', 'cta_url' => $url]]]])
            ->assertStatus(422)->assertJsonValidationErrors('data.slides.0.cta_url');
    }

    expect($hero->fresh()->data)->toEqual($before)
        ->and($home->fresh()->has_unpublished_changes)->toBeFalse();
});

it('only accepts media, packages and destinations the agency may use', function () {
    [$agency, $other] = contentAgencies();
    $home = contentHome($agency);
    $admin = superAdmin();

    $foreignImage = contentImage($other);
    $ownImage = contentImage($agency);
    $sharedImage = contentImage();

    $banner = contentSection(contentPage($agency, 'about'), 'custom_banner');
    $bannerUrl = contentUrl($agency, "pages/{$banner->website_page_id}/sections/{$banner->id}");

    $this->actingAs($admin)->putJson($bannerUrl, ['data' => [...$banner->data, 'image' => $foreignImage->id]])
        ->assertStatus(422)->assertJsonValidationErrors('data.image');
    $this->actingAs($admin)->putJson($bannerUrl, ['data' => [...$banner->data, 'image' => 999999]])
        ->assertStatus(422)->assertJsonValidationErrors('data.image');

    foreach ([$ownImage, $sharedImage] as $image) {
        $this->actingAs($admin)->putJson($bannerUrl, ['data' => [...$banner->data, 'image' => $image->id]])
            ->assertOk()->assertJsonPath("media.{$image->id}.id", $image->id);
    }
    expect($banner->fresh()->mediaAssets()->pluck('media_assets.id')->all())->toBe([$sharedImage->id]);

    // Hand-picked packages: only this agency's assignments.
    $packages = contentSection($home, 'travel_packages');
    $packagesUrl = contentUrl($agency, "pages/{$home->id}/sections/{$packages->id}");
    $mine = AgencyPackage::where('agency_id', $agency->id)->pluck('travel_package_id')->all();
    $theirs = AgencyPackage::where('agency_id', $other->id)->value('travel_package_id');

    $this->actingAs($admin)->putJson($packagesUrl, ['data' => [...$packages->data, 'source' => 'manual', 'package_ids' => [$mine[0], $theirs]]])
        ->assertStatus(422)->assertJsonValidationErrors('data.package_ids');
    $this->actingAs($admin)->putJson($packagesUrl, ['data' => [...$packages->data, 'source' => 'manual', 'package_ids' => [$mine[1], $mine[0]]]])
        ->assertOk()->assertJsonPath('section.data.package_ids', [$mine[1], $mine[0]]);

    // Destinations: only assigned ones (single and multiple pickers).
    $foreignDestination = $other->destinations()->value('destinations.id');
    $ownDestination = $agency->destinations()->value('destinations.id');

    $this->actingAs($admin)->putJson($packagesUrl, ['data' => [...$packages->data, 'source' => 'destination', 'destination_id' => $foreignDestination]])
        ->assertStatus(422)->assertJsonValidationErrors('data.destination_id');
    $this->actingAs($admin)->putJson($packagesUrl, ['data' => [...$packages->data, 'source' => 'destination', 'destination_id' => $ownDestination]])->assertOk();

    $featured = contentSection($home, 'featured_destinations');
    $this->actingAs($admin)->putJson(contentUrl($agency, "pages/{$home->id}/sections/{$featured->id}"), ['data' => [...$featured->data, 'source' => 'manual', 'destination_ids' => [$ownDestination, $foreignDestination]]])
        ->assertStatus(422)->assertJsonValidationErrors('data.destination_ids');
});

it('reorders sections and refuses lists that are not exactly the page’s sections', function () {
    [$agency, $other] = contentAgencies();
    $home = contentHome($agency);
    $order = contentOrder($home);
    $admin = superAdmin();
    $url = contentUrl($agency, "pages/{$home->id}/sections/reorder");

    $reversed = array_reverse($order);
    $this->actingAs($admin)->putJson($url, ['ids' => $reversed])->assertOk()
        ->assertJsonPath('order', $reversed)->assertJsonPath('page.has_unpublished_changes', true);
    expect(contentOrder($home))->toBe($reversed);

    $foreign = contentOrder(contentHome($other))[0];
    $this->actingAs($admin)->putJson($url, ['ids' => [...array_slice($reversed, 1), $foreign]])->assertStatus(422)->assertJsonValidationErrors('ids');
    $this->actingAs($admin)->putJson($url, ['ids' => array_slice($reversed, 1)])->assertStatus(422);
    $this->actingAs($admin)->putJson($url, ['ids' => [...$reversed, $reversed[0]]])->assertStatus(422);

    expect(contentOrder($home))->toBe($reversed);
});

it('duplicates a section below the original and deletes sections', function () {
    $agency = makeAgency();
    $home = contentHome($agency);
    $order = contentOrder($home);
    $cta = contentSection($home, 'call_to_action');
    $admin = superAdmin();

    $copyId = $this->actingAs($admin)->postJson(contentUrl($agency, "pages/{$home->id}/sections/{$cta->id}/duplicate"))
        ->assertCreated()
        ->assertJsonPath('section.type', 'call_to_action')
        ->assertJsonPath('section.label', 'Call to action (copy)')
        ->assertJsonPath('section.data.heading', $cta->data['heading'])
        ->json('section.id');

    $position = array_search($cta->id, $order, true);
    expect(contentOrder($home)[$position + 1])->toBe($copyId)
        ->and(PageSection::find($copyId)->mediaAssets()->count())->toBe($cta->mediaAssets()->count());

    $this->actingAs($admin)->deleteJson(contentUrl($agency, "pages/{$home->id}/sections/{$copyId}"))->assertOk()->assertJsonPath('order', $order);

    expect(PageSection::find($copyId))->toBeNull()
        ->and(contentOrder($home))->toBe($order);
});

it('updates the label and the visibility switches of a section', function () {
    $agency = makeAgency();
    $home = contentHome($agency);
    $section = contentSection($home, 'statistics');
    $url = contentUrl($agency, "pages/{$home->id}/sections/{$section->id}");

    $this->actingAs(superAdmin())->patchJson($url, ['label' => ' Our <b>numbers</b> ', 'is_visible' => false, 'hide_on_mobile' => true])
        ->assertOk()
        ->assertJsonPath('section.label', 'Our numbers')
        ->assertJsonPath('section.is_visible', false)
        ->assertJsonPath('section.hide_on_mobile', true)
        ->assertJsonPath('section.hide_on_desktop', false)
        ->assertJsonPath('page.has_unpublished_changes', true);

    $this->actingAs(superAdmin())->patchJson($url, ['label' => null])->assertOk()->assertJsonPath('section.label', null);
    $this->actingAs(superAdmin())->patchJson($url, ['is_visible' => 'sometimes'])->assertStatus(422);
});

it('does not flag unpublished changes when a save changes nothing', function () {
    $agency = makeAgency();
    $home = contentHome($agency);
    $section = contentSection($home, 'call_to_action');

    $this->actingAs(superAdmin())->putJson(contentUrl($agency, "pages/{$home->id}/sections/{$section->id}"), ['data' => $section->data])
        ->assertOk()->assertJsonPath('page.has_unpublished_changes', false);

    $this->actingAs(superAdmin())->putJson(contentUrl($agency, "pages/{$home->id}/sections/reorder"), ['ids' => contentOrder($home)])
        ->assertOk()->assertJsonPath('page.has_unpublished_changes', false);
});

it('keeps the public site on the published version until Publish, and Discard restores it', function () {
    $agency = makeAgency();
    $home = contentHome($agency);
    $admin = superAdmin();
    $cta = contentSection($home, 'call_to_action');
    $original = $cta->data['heading'];
    $version = $agency->fresh()->content_version;

    contentSite($agency)->assertOk()->assertSee($original);

    // 1. Edit the draft: preview changes, the live site does not.
    $this->actingAs($admin)->putJson(contentUrl($agency, "pages/{$home->id}/sections/{$cta->id}"), ['data' => [...$cta->data, 'heading' => 'Your private Dubai, drafted']])->assertOk();

    contentSite($agency)->assertOk()->assertSee($original)->assertDontSee('Your private Dubai, drafted');
    $this->actingAs($admin);
    contentPreview($agency)->assertOk()->assertSee('Your private Dubai, drafted')->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    expect($home->fresh()->has_unpublished_changes)->toBeTrue();

    // 2. Publish: the snapshot is replaced and the content version bumped.
    $this->actingAs($admin)->post(contentUrl($agency, "pages/{$home->id}/publish"))->assertRedirect()->assertSessionHas('success');

    contentSite($agency)->assertOk()->assertSee('Your private Dubai, drafted')->assertDontSee($original);
    expect($home->fresh()->has_unpublished_changes)->toBeFalse()
        ->and($agency->fresh()->content_version)->toBeGreaterThan($version);

    // 3. More draft work (edit, delete, add) … then discard it all.
    $this->actingAs($admin)->putJson(contentUrl($agency, "pages/{$home->id}/sections/{$cta->id}"), ['data' => [...$cta->data, 'heading' => 'A heading nobody should see']])->assertOk();
    $this->actingAs($admin)->deleteJson(contentUrl($agency, "pages/{$home->id}/sections/".contentSection($home, 'faqs')->id))->assertOk();
    $this->actingAs($admin)->postJson(contentUrl($agency, "pages/{$home->id}/sections"), ['type' => 'rich_text'])->assertCreated();

    contentSite($agency)->assertSee('Your private Dubai, drafted')->assertDontSee('A heading nobody should see');

    $this->actingAs($admin)->post(contentUrl($agency, "pages/{$home->id}/discard"))->assertRedirect()->assertSessionHas('success');

    $home->refresh();
    $types = PageSection::query()->where('website_page_id', $home->id)->orderBy('sort_order')->pluck('type')->map->value->all();

    expect($home->has_unpublished_changes)->toBeFalse()
        ->and($types)->toBe(array_column($home->published_sections, 'type'))
        ->and($types)->toContain('faqs')->not->toContain('rich_text')
        ->and(contentSection($home, 'call_to_action')->data['heading'])->toBe('Your private Dubai, drafted');

    $this->actingAs($admin);
    contentPreview($agency)->assertSee('Your private Dubai, drafted')->assertDontSee('A heading nobody should see');
});

it('keeps legal placeholders flagged for review until they are published', function () {
    $agency = makeAgency();
    $privacy = contentPage($agency, 'privacy-policy');
    $admin = superAdmin();

    expect($privacy->requires_review)->toBeTrue()->and($privacy->isPublished())->toBeFalse();
    contentSite($agency, '/privacy-policy')->assertNotFound();

    $this->actingAs($admin)->get(contentUrl($agency, "pages/{$privacy->id}/builder"))->assertOk()
        ->assertInertia(fn ($page) => $page->where('page.requires_review', true)->where('page.status', 'draft')->where('page.can_discard', false));

    // Nothing was ever published, so there is nothing to discard to – the draft must survive.
    $sections = contentOrder($privacy);
    $this->actingAs($admin)->post(contentUrl($agency, "pages/{$privacy->id}/discard"))->assertRedirect()->assertSessionHas('error');
    expect(contentOrder($privacy))->toBe($sections);

    // Editing does not clear the flag; publishing does.
    $text = contentSection($privacy, 'rich_text');
    $this->actingAs($admin)->putJson(contentUrl($agency, "pages/{$privacy->id}/sections/{$text->id}"), ['data' => [...$text->data, 'body' => '<p>Our reviewed privacy policy.</p>']])
        ->assertOk()->assertJsonPath('page.requires_review', true);

    $this->actingAs($admin)->post(contentUrl($agency, "pages/{$privacy->id}/publish"))->assertRedirect();

    expect($privacy->fresh()->requires_review)->toBeFalse()->and($privacy->fresh()->isPublished())->toBeTrue();
    contentSite($agency, '/privacy-policy')->assertOk()->assertSee('Our reviewed privacy policy.');
});
