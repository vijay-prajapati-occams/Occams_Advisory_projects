<?php

use App\Models\AuditLog;
use App\Models\Inquiry;
use Inertia\Testing\AssertableInertia as Assert;

require_once __DIR__.'/SalesTestHelpers.php';

it('lists inquiries with search, type, unread and date filters', function () {
    [$alpha, $beta] = salesAgencies();

    $unread = salesInquiry($alpha, ['name' => 'Unread Person']);
    $read = salesInquiry($alpha, ['name' => 'Read Person', 'read_at' => now(), 'type' => 'quotation_request']);
    $old = salesInquiry($beta, ['name' => 'Old Person']);
    $old->forceFill(['created_at' => now()->subDays(40)])->save();

    $this->actingAs(superAdmin());

    $this->get(adminUrl('inquiries'))->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('Inquiries/Index')
        ->has('inquiries.data', 3)
        ->where('counts.all', 3)->where('counts.unread', 2));

    $this->get(adminUrl('inquiries?unread=1'))->assertInertia(fn (Assert $page) => $page
        ->has('inquiries.data', 2)->where('filters.unread', '1'));

    $this->get(adminUrl('inquiries?type=quotation_request'))->assertInertia(fn (Assert $page) => $page
        ->has('inquiries.data', 1)->where('inquiries.data.0.id', $read->id)->where('inquiries.data.0.is_read', true));

    $this->get(adminUrl('inquiries?search=unread+pers'))->assertInertia(fn (Assert $page) => $page
        ->has('inquiries.data', 1)->where('inquiries.data.0.id', $unread->id)->where('inquiries.data.0.is_read', false));

    $this->get(adminUrl('inquiries?agency='.$beta->id))->assertInertia(fn (Assert $page) => $page
        ->has('inquiries.data', 1)->where('inquiries.data.0.agency.name', 'Beta Tours'));

    $this->get(adminUrl('inquiries?from='.now()->subDays(2)->toDateString().'&to='.now()->toDateString()))
        ->assertInertia(fn (Assert $page) => $page->has('inquiries.data', 2));

    $this->get(adminUrl('inquiries?sort=name&direction=asc'))->assertInertia(fn (Assert $page) => $page
        ->where('inquiries.data.0.name', 'Old Person')->where('inquiries.data.2.name', 'Unread Person'));
});

it('marks an inquiry as read when it is opened and returns the full submission', function () {
    [$alpha] = salesAgencies();
    $lead = salesLead($alpha);
    $inquiry = salesInquiry($alpha, ['package_title' => 'Dubai Package 1', 'travel_package_id' => salesPackageId($alpha), 'budget' => '$3,000'], $lead);

    expect($inquiry->read_at)->toBeNull();

    $this->actingAs(superAdmin())->getJson(adminUrl("inquiries/{$inquiry->id}"))
        ->assertOk()
        ->assertJsonPath('inquiry.id', $inquiry->id)
        ->assertJsonPath('inquiry.message', 'Hello, we would like to visit in March.')
        ->assertJsonPath('inquiry.package.title', 'Dubai Package 1')
        ->assertJsonPath('inquiry.source_url', 'https://alpha.example/packages/dubai-package-1')
        ->assertJsonPath('inquiry.lead.id', $lead->id)
        ->assertJsonPath('inquiry.is_read', true)
        ->assertJsonMissingPath('inquiry.ip_hash');

    expect($inquiry->fresh()->read_at)->not->toBeNull();

    // A plain browser visit deep-links into the list with the drawer opened.
    $this->get(adminUrl("inquiries/{$inquiry->id}"))->assertRedirect(route('admin.inquiries.index', ['open' => $inquiry->id]));
});

it('never exposes a non-http source url as a link', function () {
    [$alpha] = salesAgencies();
    $inquiry = salesInquiry($alpha, ['source_url' => 'javascript:alert(1)']);

    $this->actingAs(superAdmin())->getJson(adminUrl("inquiries/{$inquiry->id}"))->assertOk()->assertJsonPath('inquiry.source_url', null);
});

it('toggles the read state, bulk-updates and soft-deletes inquiries', function () {
    [$alpha] = salesAgencies();
    $first = salesInquiry($alpha);
    $second = salesInquiry($alpha, ['name' => 'Second']);
    $third = salesInquiry($alpha, ['name' => 'Third']);

    $this->actingAs(superAdmin());

    $this->patch(adminUrl("inquiries/{$first->id}/read"), ['read' => true])->assertRedirect();
    expect($first->fresh()->read_at)->not->toBeNull();

    $this->patch(adminUrl("inquiries/{$first->id}/read"), ['read' => false])->assertRedirect();
    expect($first->fresh()->read_at)->toBeNull();

    $this->post(adminUrl('inquiries/bulk'), ['action' => 'read', 'ids' => [$first->id, $second->id]])->assertRedirect();
    expect(Inquiry::whereNotNull('read_at')->count())->toBe(2);

    $this->post(adminUrl('inquiries/bulk'), ['action' => 'unread', 'ids' => [$second->id]])->assertRedirect();
    expect($second->fresh()->read_at)->toBeNull();

    $this->post(adminUrl('inquiries/bulk'), ['action' => 'delete', 'ids' => [$second->id, $third->id]])->assertRedirect();
    expect(Inquiry::count())->toBe(1)
        ->and(Inquiry::withTrashed()->count())->toBe(3)
        ->and(AuditLog::where('action', 'inquiry.bulk_deleted')->where('agency_id', $alpha->id)->exists())->toBeTrue();

    $this->delete(adminUrl("inquiries/{$first->id}"))->assertRedirect(route('admin.inquiries.index'));
    expect(Inquiry::count())->toBe(0)->and($first->fresh()->trashed())->toBeTrue();

    // Deleted inquiries are gone from the dashboard.
    $this->getJson(adminUrl("inquiries/{$first->id}"))->assertNotFound();
    $this->post(adminUrl('inquiries/bulk'), ['action' => 'bogus', 'ids' => [1]])->assertSessionHasErrors('action');
});

it('counts unread inquiries for the top-bar badge', function () {
    [$alpha, $beta] = salesAgencies();
    salesInquiry($alpha);
    salesInquiry($alpha, ['read_at' => now()]);
    salesInquiry($beta);

    $this->actingAs(superAdmin())->get(adminUrl('inquiries'))
        ->assertInertia(fn (Assert $page) => $page->where('nav.unread_inquiries', 2));

    $this->actingAs(restrictedAdmin([$alpha]))->get(adminUrl('inquiries'))
        ->assertInertia(fn (Assert $page) => $page->where('nav.unread_inquiries', 1));
});
