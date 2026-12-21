<?php

use App\Models\AgencyPackage;
use App\Models\AgencyPackageOverride;
use App\Models\Inquiry;
use App\Models\Lead;
use App\Models\PageSection;
use App\Models\PageViewStat;
use App\Models\WebsitePage;
use App\Notifications\NewInquiryNotification;
use App\Services\Website\PagePublisher;
use Illuminate\Support\Facades\Notification;

it('renders every generated page with indexable, server-side content', function () {
    $agency = makeAgency(['name' => 'Royal Horizon Travels', 'short_description' => 'Refined Dubai journeys.', 'email' => 'hello@royal.example', 'phone' => '+971 4 555 0100']);

    $home = $this->get(tenantUrl($agency, '/'))->assertOk();
    $home->assertSee('<h1', false)->assertSee('Refined Dubai journeys.')->assertSee('Dubai Package 1')->assertSee('application/ld+json', false)
        ->assertSee('<link rel="canonical" href="http://royal-horizon-travels.sites.test/"', false)
        ->assertSee('TravelAgency');

    $this->get(tenantUrl($agency, '/about'))->assertOk()->assertSee('Royal Horizon Travels');
    $this->get(tenantUrl($agency, '/contact'))->assertOk()->assertSee('hello@royal.example')->assertSee('name="company_website"', false);
    $this->get(tenantUrl($agency, '/thank-you'))->assertOk()->assertSee('noindex', false);
    $this->get(tenantUrl($agency, '/no-such-page'))->assertNotFound()->assertSee('We could not find that page');

    $detail = $this->get(tenantUrl($agency, '/packages/dubai-package-1'))->assertOk();
    $detail->assertSee('Dubai Package 1')->assertSee('Arrival day')->assertSee('City tour')->assertSee('Hotel accommodation')
        ->assertSee('International flights')->assertSee('Is breakfast included?')->assertSee('TouristTrip')->assertSee('Get quotation');
});

it('filters, sorts and paginates the package listing', function () {
    $destination = makeDestination('Dubai', 12);
    $agency = makeAgency(['destination_ids' => [$destination->id]]);

    $this->get(tenantUrl($agency, '/packages'))->assertOk()->assertSee('12</strong> packages', false)->assertSee('rel="next"', false);
    $this->get(tenantUrl($agency, '/packages?page=2'))->assertOk()->assertSee('Dubai Package 1')->assertSee('rel="prev"', false);

    // Price filter uses the effective price (1 500 → packages 1–3).
    $this->get(tenantUrl($agency, '/packages?price_max=1500'))->assertOk()->assertSee('3</strong> packages', false)->assertSee('noindex,follow', false);
    $this->get(tenantUrl($agency, '/packages?duration=1-4'))->assertOk()->assertSee('2</strong> packages', false);
    $this->get(tenantUrl($agency, '/packages?q=Package+12'))->assertOk()->assertSee('1</strong> package found', false);
    $this->get(tenantUrl($agency, '/packages?sort=price_desc'))->assertOk()->assertSeeInOrder(['Dubai Package 12', 'Dubai Package 11']);

    // Invalid filter values are ignored rather than erroring.
    $this->get(tenantUrl($agency, '/packages?sort=drop+table&duration=forever&price_min=abc'))->assertOk()->assertSee('12</strong> packages', false);
});

it('propagates master package edits to every agency unless a field is overridden (acceptance test 3)', function () {
    $destination = makeDestination('Dubai');
    $royal = makeAgency(['name' => 'Royal Horizon Travels', 'destination_ids' => [$destination->id]]);
    $coral = makeAgency(['name' => 'Coral Bay Holidays', 'destination_ids' => [$destination->id]]);

    $package = $destination->packages()->where('slug', 'dubai-package-1')->firstOrFail();

    // Coral overrides the title and price.
    $assignment = AgencyPackage::withoutGlobalScopes()->where('agency_id', $coral->id)->where('travel_package_id', $package->id)->sole();
    AgencyPackageOverride::create(['agency_package_id' => $assignment->id, 'agency_id' => $coral->id, 'title' => 'Coral Signature Dubai', 'price' => 777]);

    // The Super Admin edits the shared master itinerary and title.
    $package->update(['title' => 'Dubai Grand Tour']);
    $package->itineraries()->where('day_number', 2)->update(['title' => 'Desert safari evening', 'description' => 'Dune drive and dinner under the stars.']);

    $this->get(tenantUrl($royal, '/packages/dubai-package-1'))->assertOk()
        ->assertSee('Dubai Grand Tour')->assertSee('Desert safari evening')->assertSee('$500')->assertDontSee('City tour');

    $this->get(tenantUrl($coral, '/packages/dubai-package-1'))->assertOk()
        ->assertSee('Coral Signature Dubai')->assertDontSee('Dubai Grand Tour')   // overridden title wins
        ->assertSee('Desert safari evening')                                       // inherited itinerary updates
        ->assertSee('$777')->assertDontSee('Sample price for illustration');        // overridden price is no longer a sample

    // There is still exactly one master package row.
    expect($destination->packages()->where('slug', 'dubai-package-1')->count())->toBe(1);
});

it('validates and stores inquiries, creating a lead and notifying the agency (acceptance test 5)', function () {
    Notification::fake();
    $agency = makeAgency(['email' => 'desk@royal.example']);

    $this->post(tenantUrl($agency, '/inquiry'), ['name' => '', 'email' => 'nope'])->assertSessionHasErrors(['name', 'email']);
    $this->postJson(tenantUrl($agency, '/inquiry'), ['name' => 'Asha', 'travel_date' => '2001-01-01'])->assertStatus(422)->assertJsonValidationErrors(['email', 'travel_date']);

    // Honeypot filled → rejected.
    $this->postJson(tenantUrl($agency, '/inquiry'), ['name' => 'Bot', 'email' => 'bot@example.com', 'company_website' => 'http://spam.example'])->assertStatus(422);
    // Link-stuffed message → rejected.
    $this->postJson(tenantUrl($agency, '/inquiry'), ['name' => 'Bot', 'email' => 'bot@example.com', 'message' => 'http://a.example http://b.example www.c.example'])->assertStatus(422);
    expect(Inquiry::withoutGlobalScopes()->count())->toBe(0);

    cache()->flush(); // the rejected attempts above also count towards the visitor's rate limit

    $this->postJson(tenantUrl($agency, '/inquiry'), [
        'type' => 'quotation_request', 'name' => 'Asha <b>Traveller</b>', 'email' => 'Asha@Example.com', 'phone' => '+44 20 7946 0000',
        'travel_date' => now()->addMonth()->toDateString(), 'adults' => 2, 'children' => 1, 'budget' => 'USD 3,000', 'package' => 'dubai-package-2', 'message' => 'Anniversary trip.',
    ])->assertOk()->assertJsonStructure(['message', 'redirect']);

    $inquiry = Inquiry::withoutGlobalScopes()->sole();
    $lead = Lead::withoutGlobalScopes()->sole();

    expect($inquiry->agency_id)->toBe($agency->id)
        ->and($inquiry->name)->toBe('Asha Traveller')                 // markup stripped
        ->and($inquiry->email)->toBe('asha@example.com')
        ->and($inquiry->type->value)->toBe('quotation_request')
        ->and($inquiry->package_title)->toBe('Dubai Package 2')
        ->and($inquiry->ip_hash)->not->toBeNull()->not->toContain('127.0.0.1')
        ->and($lead->status->value)->toBe('new')
        ->and($lead->activities()->withoutGlobalScopes()->count())->toBe(2);

    Notification::assertSentOnDemand(NewInquiryNotification::class, fn ($notification, $channels, $notifiable) => $notifiable->routes['mail'] === ['desk@royal.example']);

    // A second inquiry from the same person joins the open lead instead of duplicating it.
    $this->postJson(tenantUrl($agency, '/inquiry'), ['name' => 'Asha Traveller', 'email' => 'asha@example.com'])->assertOk();
    expect(Lead::withoutGlobalScopes()->count())->toBe(1)->and(Inquiry::withoutGlobalScopes()->count())->toBe(2);
});

it('rate limits inquiry submissions per visitor', function () {
    $agency = makeAgency();

    foreach (range(1, 4) as $i) {
        $this->postJson(tenantUrl($agency, '/inquiry'), ['name' => "Visitor $i", 'email' => "v$i@example.com"])->assertOk();
    }

    $this->postJson(tenantUrl($agency, '/inquiry'), ['name' => 'Visitor 5', 'email' => 'v5@example.com'])->assertStatus(429);
});

it('keeps demo sites out of search engines and serves a correct sitemap for real ones', function () {
    $demo = makeAgency(['name' => 'Demo Travel', 'is_demo' => true]);
    $real = makeAgency(['name' => 'Real Travel', 'is_demo' => false]);

    $this->get(tenantUrl($demo, '/'))->assertSee('content="noindex,nofollow"', false);
    $this->get(tenantUrl($demo, '/robots.txt'))->assertOk()->assertSee('Disallow: /');
    expect($this->get(tenantUrl($demo, '/sitemap.xml'))->assertOk()->getContent())->not->toContain('<loc>');

    $this->get(tenantUrl($real, '/'))->assertSee('content="index,follow"', false);
    $this->get(tenantUrl($real, '/robots.txt'))->assertSee('Sitemap: http://real-travel.sites.test/sitemap.xml');

    $sitemap = $this->get(tenantUrl($real, '/sitemap.xml'))->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8')->getContent();
    expect($sitemap)->toContain('<loc>http://real-travel.sites.test/</loc>')->toContain('/about')->toContain('/packages</loc>')
        ->not->toContain('thank-you')->not->toContain('privacy-policy')        // unpublished legal placeholders
        ->not->toContain('/packages/dubai-package-1');                         // inherited (duplicate) content is not submitted

    // Duplicate-content strategy: a package page becomes indexable once the agency writes its own copy.
    $this->get(tenantUrl($real, '/packages/dubai-package-1'))->assertSee('content="noindex,follow"', false);

    $assignment = AgencyPackage::withoutGlobalScopes()->where('agency_id', $real->id)->firstOrFail();
    AgencyPackageOverride::create(['agency_package_id' => $assignment->id, 'agency_id' => $real->id, 'description' => 'Our own take on this journey.']);
    $real->touchContent();

    $slug = $assignment->package->slug;
    $this->get(tenantUrl($real, "/packages/$slug"))->assertSee('content="index,follow"', false)->assertSee('Our own take on this journey.');
    expect($this->get(tenantUrl($real, '/sitemap.xml'))->getContent())->toContain("/packages/$slug");
});

it('renders only published section content and escapes or strips unsafe markup', function () {
    $agency = makeAgency();
    $home = WebsitePage::withoutGlobalScopes()->where('agency_id', $agency->id)->where('type', 'home')->sole();
    $publisher = app(PagePublisher::class);

    $section = $publisher->createSection($home, 'rich_text', [
        'heading' => 'Hello <script>alert(1)</script> world',
        'body' => '<p onclick="steal()">Safe text</p><script>alert(2)</script><a href="javascript:alert(3)">bad</a><iframe src="//evil"></iframe>',
    ]);

    expect($section->data['heading'])->toBe('Hello alert(1) world')
        ->and($section->data['body'])->toContain('<p>Safe text</p>')->not->toContain('script')->not->toContain('onclick')->not->toContain('javascript:')->not->toContain('iframe');

    // Draft only: the public site does not show it yet.
    $this->get(tenantUrl($agency, '/'))->assertOk()->assertDontSee('Safe text');

    $publisher->publish($home->setRelation('agency', $agency));
    $this->get(tenantUrl($agency->fresh(), '/'))->assertOk()->assertSee('Safe text')->assertDontSee('<script>alert', false);

    // Empty testimonial sections are never rendered (no invented reviews).
    expect(PageSection::withoutGlobalScopes()->where('website_page_id', $home->id)->where('type', 'testimonials')->exists())->toBeTrue();
    $this->get(tenantUrl($agency->fresh(), '/'))->assertDontSee('What our travellers say');
});

it('counts page views per agency without storing visitor identifiers', function () {
    $royal = makeAgency(['name' => 'Royal Horizon Travels']);
    $coral = makeAgency(['name' => 'Coral Bay Holidays']);

    $browser = ['User-Agent' => 'Mozilla/5.0 (Macintosh) AppleWebKit/605 Safari/605'];
    $this->get(tenantUrl($royal, '/'), $browser)->assertOk();
    $this->get(tenantUrl($royal, '/'), $browser)->assertOk();
    $this->get(tenantUrl($royal, '/packages/dubai-package-1'), $browser)->assertOk();
    $this->get(tenantUrl($royal, '/'), ['User-Agent' => 'Googlebot/2.1'])->assertOk();   // bots are not counted

    $stats = PageViewStat::withoutGlobalScopes()->get();
    expect($stats->where('agency_id', $royal->id)->sum('views'))->toBe(3)
        ->and($stats->where('agency_id', $coral->id)->sum('views'))->toBe(0)
        ->and($stats->firstWhere('path', '/packages/dubai-package-1')->travel_package_id)->not->toBeNull();
});

it('serves cached pages with a fresh CSRF token and invalidates on content change', function () {
    config(['tenancy.page_cache.enabled' => true]);
    $agency = makeAgency(['phone' => '+971 4 555 0100']);

    $first = $this->get(tenantUrl($agency, '/contact'))->assertOk()->assertHeader('X-Site-Cache', 'MISS');
    $second = $this->get(tenantUrl($agency, '/contact'))->assertOk()->assertHeader('X-Site-Cache', 'HIT');

    expect($second->getContent())->toContain('name="_token" value="'.csrf_token().'"')->not->toContain('%%TAF_CSRF%%');

    // Any content change bumps the version → the next request is rendered fresh.
    $agency->update(['phone' => '+971 4 555 0999']);
    $agency->touchContent();
    $this->get(tenantUrl($agency->fresh(), '/contact'))->assertHeader('X-Site-Cache', 'MISS')->assertSee('+971 4 555 0999')->assertDontSee('+971 4 555 0100');
});
