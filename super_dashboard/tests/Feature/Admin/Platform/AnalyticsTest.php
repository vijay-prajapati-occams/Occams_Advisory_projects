<?php

use App\Models\Agency;
use App\Models\Inquiry;
use App\Models\Lead;
use App\Models\PageViewStat;
use App\Models\TravelPackage;

function seedViews(Agency $agency, string $path, int $views, int $daysAgo, ?int $packageId = null): void
{
    PageViewStat::create(['agency_id' => $agency->id, 'travel_package_id' => $packageId, 'date' => now()->subDays($daysAgo)->toDateString(), 'path' => $path, 'views' => $views]);
}

function seedInquiry(Agency $agency, int $daysAgo, string $type = 'inquiry'): void
{
    $lead = Lead::create(['agency_id' => $agency->id, 'name' => 'Asha', 'email' => 'asha'.fake()->unique()->numberBetween(1, 999999).'@example.com', 'status' => 'new']);
    $lead->forceFill(['created_at' => now()->subDays($daysAgo)])->saveQuietly();

    $inquiry = Inquiry::create(['agency_id' => $agency->id, 'lead_id' => $lead->id, 'type' => $type, 'name' => 'Asha', 'email' => $lead->email]);
    $inquiry->forceFill(['created_at' => now()->subDays($daysAgo)])->saveQuietly();
}

it('shows honest empty analytics when there is no traffic', function () {
    $admin = superAdmin();
    makeAgency();

    $this->actingAs($admin)->get(adminUrl('analytics'))->assertOk()
        ->assertInertia(fn ($page) => $page->component('Analytics/Index')
            ->where('period.days', 30)
            ->where('kpis.views', ['value' => 0, 'change' => null])
            ->where('kpis.inquiries', ['value' => 0, 'change' => null])
            ->where('kpis.conversion', ['value' => null, 'change' => null])
            ->has('trend', 30)
            ->where('topPages', [])
            ->where('topPackages', [])
            ->where('websites.total', 1)
            ->where('websites.data.0.views', 0)
            ->where('websites.data.0.conversion', null));
});

it('aggregates page views, inquiries and conversion for the selected period', function () {
    $admin = superAdmin();
    $royal = makeAgency(['name' => 'Royal Horizon Travels']);
    $blue = makeAgency(['name' => 'Bluewave Holidays']);
    $package = TravelPackage::firstOrFail();

    // Current 7 days: Royal 150 views (100 home, 50 package), Bluewave 50.
    seedViews($royal, '/', 60, 0);
    seedViews($royal, '/', 40, 3);
    seedViews($royal, '/packages/'.$package->slug, 50, 2, $package->id);
    seedViews($blue, '/', 50, 6);
    // Previous 7 days: 100 views in total. Older than that: ignored by the 7-day range.
    seedViews($royal, '/', 100, 8);
    seedViews($blue, '/contact', 999, 20);

    // Current: 3 inquiries on Royal (1 quotation request), 1 on Bluewave. Previous: 2.
    seedInquiry($royal, 0);
    seedInquiry($royal, 1);
    seedInquiry($royal, 5, 'quotation_request');
    seedInquiry($blue, 4);
    seedInquiry($royal, 9);
    seedInquiry($blue, 12, 'quotation_request');

    $this->actingAs($admin)->get(adminUrl('analytics?range=7'))->assertOk()
        ->assertInertia(fn ($page) => $page
            ->where('period.days', 7)
            ->where('period.to', now()->toDateString())
            ->where('period.from', now()->subDays(6)->toDateString())
            ->where('kpis.views', ['value' => 200, 'change' => 100])                    // 200 vs 100
            ->where('kpis.inquiries', ['value' => 4, 'change' => 100])                  // 4 vs 2
            ->where('kpis.quotation_requests', ['value' => 1, 'change' => 0])           // 1 vs 1
            ->where('kpis.conversion.value', 2)                                         // 4 ÷ 200
            ->where('kpis.conversion.change', 0)                                        // previous: 2 ÷ 100 = 2 %
            ->has('trend', 7)
            ->where('trend.6.views', 60)->where('trend.6.inquiries', 1)
            ->where('trend.3.views', 40)
            ->where('topPages.0', ['label' => '/', 'value' => 100, 'sublabel' => 'Royal Horizon Travels', 'href' => null])
            ->has('topPages', 3)
            ->where('topPackages.0.label', $package->title)->where('topPackages.0.value', 50)
            ->has('topPackages', 1)
            ->where('websites.total', 2)
            ->where('websites.data.0.name', 'Royal Horizon Travels')                    // default sort: most views first
            ->where('websites.data.0.views', 150)->where('websites.data.0.inquiries', 3)->where('websites.data.0.leads', 3)
            ->where('websites.data.0.conversion', 2)
            ->where('websites.data.1.views', 50)->where('websites.data.1.conversion', 2));

    // 30 days includes the older rows; the comparison table re-sorts on request.
    $this->actingAs($admin)->get(adminUrl('analytics?range=30&sort=views&direction=desc'))->assertOk()
        ->assertInertia(fn ($page) => $page->where('kpis.views.value', 1299)->where('kpis.inquiries.value', 6)
            ->where('websites.data.0.name', 'Bluewave Holidays')->where('websites.data.0.views', 1049));

    $this->actingAs($admin)->get(adminUrl('analytics?range=7&sort=name&direction=asc'))->assertOk()
        ->assertInertia(fn ($page) => $page->where('websites.data.0.name', 'Bluewave Holidays'));

    // Agency filter narrows every widget.
    $this->actingAs($admin)->get(adminUrl('analytics?range=7&agency='.$blue->id))->assertOk()
        ->assertInertia(fn ($page) => $page->where('kpis.views.value', 50)->where('kpis.inquiries.value', 1)->where('kpis.conversion.value', 2)
            ->where('selectedAgency.name', 'Bluewave Holidays')->where('websites.total', 1)->where('topPackages', [])
            ->where('topPages.0.sublabel', null));

    // An unknown range falls back to 30 days.
    $this->actingAs($admin)->get(adminUrl('analytics?range=365'))->assertOk()->assertInertia(fn ($page) => $page->where('period.days', 30));
});

it('limits analytics to the admin\'s own agencies', function () {
    $royal = makeAgency(['name' => 'Royal Horizon Travels']);
    $blue = makeAgency(['name' => 'Bluewave Holidays']);
    $manager = restrictedAdmin([$royal]);   // Admin role includes analytics.view

    seedViews($royal, '/', 30, 1);
    seedViews($blue, '/', 500, 1);
    seedInquiry($royal, 1);
    seedInquiry($blue, 1);

    $this->actingAs($manager)->get(adminUrl('analytics?range=7'))->assertOk()
        ->assertInertia(fn ($page) => $page->where('kpis.views.value', 30)->where('kpis.inquiries.value', 1)
            ->has('agencies', 1)->where('websites.total', 1)->where('websites.data.0.name', 'Royal Horizon Travels')
            ->where('topPages', fn ($pages) => collect($pages)->sum('value') === 30));

    $this->actingAs($manager)->get(adminUrl('analytics?agency='.$blue->id))->assertForbidden();
    $this->actingAs($manager)->get(adminUrl('analytics?agency=999999'))->assertNotFound();
});
