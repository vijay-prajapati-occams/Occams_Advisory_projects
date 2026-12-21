<?php

use App\Models\NavigationItem;
use App\Models\NavigationMenu;

require_once __DIR__.'/ContentTestHelpers.php';

it('shows the three menus with their links and the pages they can target', function () {
    $agency = makeAgency();

    $this->actingAs(superAdmin())->get(contentUrl($agency, 'menus'))->assertOk()
        ->assertInertia(fn ($page) => $page->component('Menus/Index')
            ->has('menus', 3)
            ->where('menus.0.location', 'header')->has('menus.0.items', 4)
            ->where('menus.0.items.1.type', 'packages')
            ->where('menus.1.location', 'footer')
            ->where('menus.2.location', 'legal')->has('menus.2.items', 3)
            ->has('pages', 8)
            ->where('pages', fn ($pages) => collect($pages)->where('status', 'draft')->count() === 3));
});

it('replaces a menu atomically and the public site follows', function () {
    $agency = makeAgency();
    $admin = superAdmin();
    $about = contentPage($agency, 'about');
    $version = $agency->fresh()->content_version;
    $oldIds = NavigationItem::whereHas('menu', fn ($q) => $q->where('agency_id', $agency->id)->where('location', 'header'))->pluck('id');

    $this->actingAs($admin)->put(contentUrl($agency, 'menus/header'), ['items' => [
        ['label' => 'Our <b>Story</b>', 'type' => 'page', 'website_page_id' => $about->id, 'url' => 'https://ignored.example', 'open_in_new_tab' => false, 'is_visible' => true],
        ['label' => 'Every journey', 'type' => 'packages', 'website_page_id' => $about->id],
        ['label' => 'Travel blog', 'type' => 'url', 'url' => 'https://blog.example.com/dubai', 'open_in_new_tab' => true],
        ['label' => 'Dubai deals', 'type' => 'url', 'url' => '/packages?destination=dubai'],
        ['label' => 'Secret link', 'type' => 'url', 'url' => 'https://hidden.example.com', 'is_visible' => false],
    ]])->assertRedirect()->assertSessionHasNoErrors()->assertSessionHas('success');

    $items = NavigationMenu::where('agency_id', $agency->id)->where('location', 'header')->sole()->items()->get();

    expect($items->pluck('label')->all())->toBe(['Our Story', 'Every journey', 'Travel blog', 'Dubai deals', 'Secret link'])
        ->and($items->pluck('sort_order')->all())->toBe([0, 1, 2, 3, 4])
        ->and($items[0]->url)->toBeNull()                       // only the target matching the type is stored
        ->and($items[1]->website_page_id)->toBeNull()
        ->and($items[2]->open_in_new_tab)->toBeTrue()
        ->and(NavigationItem::whereIn('id', $oldIds)->count())->toBe(0)
        ->and($agency->fresh()->content_version)->toBeGreaterThan($version);

    contentSite($agency)->assertOk()
        ->assertSeeInOrder(['Our Story', 'Every journey', 'Travel blog', 'Dubai deals'])
        ->assertSee('https://blog.example.com/dubai', false)
        ->assertDontSee('Secret link')
        ->assertDontSee('hidden.example.com');

    // An empty list clears the menu.
    $this->actingAs($admin)->put(contentUrl($agency, 'menus/header'), ['items' => []])->assertSessionHasNoErrors();
    expect(NavigationMenu::where('agency_id', $agency->id)->where('location', 'header')->sole()->items()->count())->toBe(0);
});

it('validates links and keeps the saved menu when anything is wrong', function () {
    [$agency, $other] = contentAgencies();
    $admin = superAdmin();
    $before = NavigationItem::where('agency_id', $agency->id)->orderBy('id')->pluck('label', 'id')->all();

    $this->actingAs($admin)->put(contentUrl($agency, 'menus/header'), ['items' => [
        ['label' => 'Fine', 'type' => 'packages'],
        ['label' => 'Script', 'type' => 'url', 'url' => 'javascript:alert(1)'],
        ['label' => 'Protocol relative', 'type' => 'url', 'url' => '//evil.example'],
        ['label' => 'Mail', 'type' => 'url', 'url' => 'mailto:someone@example.com'],
        ['label' => '', 'type' => 'url', 'url' => 'https://ok.example'],
        ['label' => 'No address', 'type' => 'url'],
        ['label' => 'No page', 'type' => 'page'],
        ['label' => 'Foreign page', 'type' => 'page', 'website_page_id' => contentPage($other, 'about')->id],
        ['label' => 'Unknown type', 'type' => 'dropdown'],
    ]])->assertSessionHasErrors([
        'items.1.url', 'items.2.url', 'items.3.url', 'items.4.label', 'items.5.url', 'items.6.website_page_id', 'items.7.website_page_id', 'items.8.type',
    ])->assertSessionDoesntHaveErrors(['items.0.label', 'items.0.type']);

    $this->actingAs($admin)->put(contentUrl($agency, 'menus/header'), ['items' => array_fill(0, 21, ['label' => 'Link', 'type' => 'packages'])])
        ->assertSessionHasErrors('items');

    $this->actingAs($admin)->put(contentUrl($agency, 'menus/sidebar'), ['items' => []])->assertNotFound();

    expect(NavigationItem::where('agency_id', $agency->id)->orderBy('id')->pluck('label', 'id')->all())->toBe($before);
});

it('hides links to unpublished pages on the public site until the page is published', function () {
    $agency = makeAgency();
    $admin = superAdmin();
    $privacy = contentPage($agency, 'privacy-policy'); // generated as a draft placeholder

    $this->actingAs($admin)->put(contentUrl($agency, 'menus/header'), ['items' => [
        ['label' => 'Start here', 'type' => 'page', 'website_page_id' => contentHome($agency)->id],
        ['label' => 'Data protection notice', 'type' => 'page', 'website_page_id' => $privacy->id],
    ]])->assertSessionHasNoErrors();

    contentSite($agency)->assertOk()->assertSee('Start here')->assertDontSee('Data protection notice');

    // The dashboard preview shows drafts, and the menu screen can tell which targets are drafts.
    $this->actingAs($admin);
    contentPreview($agency)->assertSee('Data protection notice');
    $this->actingAs($admin)->get(contentUrl($agency, 'menus'))
        ->assertInertia(fn ($page) => $page->where('menus.0.items.1.website_page_id', $privacy->id)
            ->where('pages', fn ($pages) => collect($pages)->firstWhere('id', $privacy->id)['status'] === 'draft'));

    $this->actingAs($admin)->post(contentUrl($agency, "pages/{$privacy->id}/publish"));
    contentSite($agency)->assertSee('Data protection notice');
});

it('creates a menu on first save when the website has none for that location', function () {
    $agency = makeAgency();
    NavigationMenu::where('agency_id', $agency->id)->where('location', 'legal')->delete();

    $this->actingAs(superAdmin())->get(contentUrl($agency, 'menus'))->assertOk()
        ->assertInertia(fn ($page) => $page->has('menus', 3)->has('menus.2.items', 0));

    $this->actingAs(superAdmin())->put(contentUrl($agency, 'menus/legal'), ['items' => [['label' => 'Imprint', 'type' => 'url', 'url' => '/about']]])
        ->assertSessionHasNoErrors();

    expect(NavigationMenu::where('agency_id', $agency->id)->where('location', 'legal')->sole()->items()->pluck('label')->all())->toBe(['Imprint']);
});
