<?php

use App\Enums\LeadStatus;
use App\Enums\QuotationStatus;
use App\Models\Inquiry;
use App\Models\Lead;
use App\Models\LeadNote;
use App\Models\Quotation;
use Illuminate\Support\Facades\Mail;
use Inertia\Testing\AssertableInertia as Assert;

require_once __DIR__.'/SalesTestHelpers.php';

/*
| Tenant isolation + authorisation for every Sales endpoint.
| "mine" belongs to Alpha Travel (the restricted admin's agency), "theirs" to Beta Tours.
*/

beforeEach(function () {
    [$this->alpha, $this->beta] = salesAgencies();
    $owner = superAdmin();

    $this->mine = (object) [
        'lead' => $lead = salesLead($this->alpha, ['name' => 'Mine Lead', 'email' => 'mine@example.com']),
        'inquiry' => salesInquiry($this->alpha, ['name' => 'Mine Inquiry'], $lead),
        'quotation' => createQuotation($owner, $this->alpha, ['customer_name' => 'Mine Customer', 'lead_id' => $lead->id]),
    ];
    $this->theirs = (object) [
        'lead' => $lead = salesLead($this->beta, ['name' => 'Their Lead', 'email' => 'theirs@example.com']),
        'inquiry' => salesInquiry($this->beta, ['name' => 'Their Inquiry'], $lead),
        'quotation' => createQuotation($owner, $this->beta, ['customer_name' => 'Their Customer', 'destination' => 'Bali', 'lead_id' => $lead->id]),
        'note' => LeadNote::create(['agency_id' => $this->beta->id, 'lead_id' => $lead->id, 'user_id' => $owner->id, 'body' => 'Confidential note']),
    ];

    auth()->logout();
});

it('redirects guests to the login page', function (string $method, string $path) {
    $this->{$method}(adminUrl($path))->assertRedirect(route('login'));
})->with([
    ['get', 'inquiries'], ['get', 'leads'], ['get', 'leads/export'], ['get', 'quotations'], ['get', 'quotations/create'],
    ['post', 'quotations'], ['post', 'leads/bulk'], ['post', 'inquiries/bulk'],
]);

it('shows a restricted admin only the records of their own agencies in every list', function () {
    $this->actingAs(restrictedAdmin([$this->alpha]));

    $this->get(adminUrl('inquiries'))->assertOk()->assertInertia(fn (Assert $page) => $page
        ->has('inquiries.data', 1)->where('inquiries.data.0.name', 'Mine Inquiry')
        ->where('counts.all', 1)
        ->has('agencies', 1)->where('agencies.0.label', 'Alpha Travel'));

    $this->get(adminUrl('leads'))->assertOk()->assertInertia(fn (Assert $page) => $page
        ->has('leads.data', 1)->where('leads.data.0.name', 'Mine Lead')
        ->where('counts', fn ($counts) => array_sum(collect($counts)->all()) === 1)
        ->has('agencies', 1));

    $this->get(adminUrl('leads?view=board'))->assertInertia(fn (Assert $page) => $page
        ->where('board', fn ($board) => collect($board)->sum(fn ($column) => count($column['leads'])) === 1));

    $this->get(adminUrl('quotations'))->assertOk()->assertInertia(fn (Assert $page) => $page
        ->has('quotations.data', 1)->where('quotations.data.0.customer_name', 'Mine Customer')
        ->where('counts', fn ($counts) => array_sum(collect($counts)->all()) === 1)
        ->has('agencies', 1));

    // Filtering by the other agency's id or searching for its records finds nothing.
    $this->get(adminUrl('leads?agency='.$this->beta->id))->assertInertia(fn (Assert $page) => $page->has('leads.data', 0));
    $this->get(adminUrl('leads?search=Their'))->assertInertia(fn (Assert $page) => $page->has('leads.data', 0));
    $this->get(adminUrl('inquiries?agency='.$this->beta->id))->assertInertia(fn (Assert $page) => $page->has('inquiries.data', 0));
    $this->get(adminUrl('quotations?search=Their'))->assertInertia(fn (Assert $page) => $page->has('quotations.data', 0));

    // The quotation form only offers the user's own agencies.
    $this->get(adminUrl('quotations/create'))->assertOk()->assertInertia(fn (Assert $page) => $page
        ->has('agencies', 1)->where('agencies.0.value', $this->alpha->id));
});

it('lets a restricted admin work on their own agency', function () {
    $this->actingAs(restrictedAdmin([$this->alpha]));

    $this->get(adminUrl("leads/{$this->mine->lead->id}"))->assertOk();
    $this->getJson(adminUrl("inquiries/{$this->mine->inquiry->id}"))->assertOk();
    $this->get(adminUrl("quotations/{$this->mine->quotation->id}"))->assertOk();
    $this->get(adminUrl("quotations/{$this->mine->quotation->id}/preview"))->assertOk();
    $this->get(adminUrl("quotations/{$this->mine->quotation->id}/pdf"))->assertOk();
    $this->patch(adminUrl("leads/{$this->mine->lead->id}/status"), ['status' => 'contacted'])->assertRedirect();
    $this->post(adminUrl('quotations'), quotationPayload($this->alpha))->assertRedirect()->assertSessionHasNoErrors();

    expect($this->mine->lead->fresh()->status)->toBe(LeadStatus::Contacted)
        ->and(Quotation::where('agency_id', $this->alpha->id)->count())->toBe(2);
});

it('blocks every single-record endpoint of another agency', function (string $method, string $path, array $data = []) {
    Mail::fake();

    $path = strtr($path, [
        '{lead}' => $this->theirs->lead->id, '{inquiry}' => $this->theirs->inquiry->id,
        '{quotation}' => $this->theirs->quotation->id, '{note}' => $this->theirs->note->id, '{agency}' => $this->beta->id,
    ]);

    $snapshot = fn () => [
        $this->theirs->lead->fresh()->only(['status', 'assigned_to']),
        $this->theirs->inquiry->fresh()?->only(['read_at', 'deleted_at']),
        $this->theirs->quotation->fresh()?->only(['status', 'sent_at', 'total', 'customer_name']),
        LeadNote::count(), Quotation::withTrashed()->count(), Inquiry::withTrashed()->whereNotNull('deleted_at')->count(),
    ];
    $before = $snapshot();

    $this->actingAs(restrictedAdmin([$this->alpha]));

    $response = $method === 'getJson' ? $this->getJson(adminUrl($path)) : $this->{$method}(adminUrl($path), $data);

    expect($response->status())->toBeIn([403, 404]);
    expect($snapshot())->toEqual($before);
    Mail::assertNothingQueued();
})->with([
    'inquiry detail' => ['getJson', 'inquiries/{inquiry}'],
    'inquiry detail (browser)' => ['get', 'inquiries/{inquiry}'],
    'inquiry read' => ['patch', 'inquiries/{inquiry}/read', ['read' => true]],
    'inquiry delete' => ['delete', 'inquiries/{inquiry}'],
    'lead detail' => ['get', 'leads/{lead}'],
    'lead status' => ['patch', 'leads/{lead}/status', ['status' => 'closed']],
    'lead assign' => ['patch', 'leads/{lead}/assign', ['assigned_to' => null]],
    'lead note' => ['post', 'leads/{lead}/notes', ['body' => 'Intruder']],
    'lead note delete' => ['delete', 'leads/{lead}/notes/{note}'],
    'quotation detail' => ['get', 'quotations/{quotation}'],
    'quotation edit' => ['get', 'quotations/{quotation}/edit'],
    'quotation update' => ['put', 'quotations/{quotation}', ['customer_name' => 'Hacked', 'adults' => 1, 'adult_price' => 1, 'currency' => 'USD']],
    'quotation delete' => ['delete', 'quotations/{quotation}'],
    'quotation preview' => ['get', 'quotations/{quotation}/preview'],
    'quotation pdf' => ['get', 'quotations/{quotation}/pdf'],
    'quotation email' => ['post', 'quotations/{quotation}/email'],
    'quotation sent' => ['post', 'quotations/{quotation}/sent'],
    'quotation revise' => ['post', 'quotations/{quotation}/revise'],
    'quotation status' => ['patch', 'quotations/{quotation}/status', ['status' => 'expired']],
    'quotation from lead' => ['get', 'quotations/create?lead={lead}'],
    'quotation for agency' => ['get', 'quotations/create?agency={agency}'],
    'package picker' => ['getJson', 'quotations/packages?agency={agency}'],
    'package prefill' => ['getJson', 'quotations/prefill?agency={agency}&package=1'],
]);

it('never creates a quotation for another agency or with its lead / package', function () {
    $this->actingAs(restrictedAdmin([$this->alpha]));
    $count = Quotation::count();

    $this->post(adminUrl('quotations'), quotationPayload($this->beta))->assertForbidden();
    $this->post(adminUrl('quotations'), quotationPayload($this->alpha, ['lead_id' => $this->theirs->lead->id]))->assertSessionHasErrors('lead_id');
    $this->post(adminUrl('quotations'), quotationPayload($this->alpha, ['travel_package_id' => salesPackageId($this->beta)]))->assertSessionHasErrors('travel_package_id');

    expect(Quotation::count())->toBe($count);
});

it('ignores foreign ids in bulk actions', function () {
    $user = restrictedAdmin([$this->alpha]);
    $this->actingAs($user);
    $history = $this->theirs->lead->activities()->count();

    $this->post(adminUrl('leads/bulk'), ['action' => 'status', 'ids' => [$this->mine->lead->id, $this->theirs->lead->id], 'status' => 'closed'])->assertRedirect();
    $this->post(adminUrl('leads/bulk'), ['action' => 'assign', 'ids' => [$this->mine->lead->id, $this->theirs->lead->id], 'assigned_to' => $user->id])->assertRedirect();

    expect($this->mine->lead->fresh()->status)->toBe(LeadStatus::Closed)
        ->and($this->mine->lead->fresh()->assigned_to)->toBe($user->id)
        ->and($this->theirs->lead->fresh()->status)->toBe(LeadStatus::New)
        ->and($this->theirs->lead->fresh()->assigned_to)->toBeNull()
        ->and($this->theirs->lead->activities()->count())->toBe($history);

    $this->post(adminUrl('inquiries/bulk'), ['action' => 'read', 'ids' => [$this->mine->inquiry->id, $this->theirs->inquiry->id]])->assertRedirect();
    $this->post(adminUrl('inquiries/bulk'), ['action' => 'delete', 'ids' => [$this->theirs->inquiry->id]])->assertRedirect();

    expect($this->mine->inquiry->fresh()->read_at)->not->toBeNull()
        ->and($this->theirs->inquiry->fresh()->read_at)->toBeNull()
        ->and($this->theirs->inquiry->fresh()->trashed())->toBeFalse();
});

it('offers only assignees who can work on the lead\'s agency and never lists outsiders', function () {
    $mineManager = restrictedAdmin([$this->alpha]);
    $theirManager = restrictedAdmin([$this->beta]);

    $this->actingAs($mineManager);

    $ids = fn ($assignees) => collect($assignees)->pluck('value');

    $this->get(adminUrl("leads/{$this->mine->lead->id}"))->assertInertia(fn (Assert $page) => $page
        ->where('assignees', fn ($assignees) => $ids($assignees)->contains($mineManager->id) && ! $ids($assignees)->contains($theirManager->id)));

    $this->get(adminUrl('leads'))->assertInertia(fn (Assert $page) => $page
        ->where('assignees', fn ($assignees) => $ids($assignees)->contains($mineManager->id) && ! $ids($assignees)->contains($theirManager->id)));

    // Even a Super Admin cannot assign a lead to someone without access to its agency.
    $this->actingAs(superAdmin())->patch(adminUrl("leads/{$this->mine->lead->id}/assign"), ['assigned_to' => $theirManager->id])->assertSessionHasErrors('assigned_to');
    expect($this->mine->lead->fresh()->assigned_to)->toBeNull();
});

it('requires the matching permission for every module', function () {
    $lead = $this->mine->lead;
    $inquiry = $this->mine->inquiry;
    $quotation = $this->mine->quotation;

    // No sales permissions at all.
    $this->actingAs(restrictedAdmin([$this->alpha], ['agencies.view']));
    foreach (['inquiries', 'leads', 'leads/export', "leads/{$lead->id}", 'quotations', 'quotations/create', "quotations/{$quotation->id}", "quotations/{$quotation->id}/pdf", "quotations/{$quotation->id}/preview"] as $path) {
        $this->get(adminUrl($path))->assertForbidden();
    }
    $this->getJson(adminUrl("inquiries/{$inquiry->id}"))->assertForbidden();
    $this->post(adminUrl('quotations'), quotationPayload($this->alpha))->assertForbidden();

    // View-only: can read leads and inquiries, cannot change anything, export or touch quotations.
    $this->actingAs(restrictedAdmin([$this->alpha], ['leads.view']));
    $this->get(adminUrl('leads'))->assertOk();
    $this->get(adminUrl('inquiries'))->assertOk();
    $this->get(adminUrl("leads/{$lead->id}"))->assertOk()->assertInertia(fn (Assert $page) => $page
        ->where('can.manage', false)->where('can.quote', false)->where('assignees', []));
    $this->getJson(adminUrl("inquiries/{$inquiry->id}"))->assertOk();

    $this->patch(adminUrl("leads/{$lead->id}/status"), ['status' => 'closed'])->assertForbidden();
    $this->patch(adminUrl("leads/{$lead->id}/assign"), ['assigned_to' => null])->assertForbidden();
    $this->post(adminUrl("leads/{$lead->id}/notes"), ['body' => 'Nope'])->assertForbidden();
    $this->post(adminUrl('leads/bulk'), ['action' => 'status', 'ids' => [$lead->id], 'status' => 'closed'])->assertForbidden();
    $this->get(adminUrl('leads/export'))->assertForbidden();
    $this->patch(adminUrl("inquiries/{$inquiry->id}/read"), ['read' => false])->assertForbidden();
    $this->delete(adminUrl("inquiries/{$inquiry->id}"))->assertForbidden();
    $this->post(adminUrl('inquiries/bulk'), ['action' => 'delete', 'ids' => [$inquiry->id]])->assertForbidden();
    $this->get(adminUrl('quotations'))->assertForbidden();
    $this->get(adminUrl("quotations/{$quotation->id}"))->assertForbidden();
    $this->get(adminUrl("quotations/{$quotation->id}/pdf"))->assertForbidden();
    $this->post(adminUrl("quotations/{$quotation->id}/sent"))->assertForbidden();
    $this->post(adminUrl("quotations/{$quotation->id}/email"))->assertForbidden();
    $this->post(adminUrl("quotations/{$quotation->id}/revise"))->assertForbidden();
    $this->get(adminUrl('quotations/create?lead='.$lead->id))->assertForbidden();
    $this->getJson(adminUrl('quotations/packages?agency='.$this->alpha->id))->assertForbidden();

    expect($lead->fresh()->status)->toBe(LeadStatus::New)
        ->and($inquiry->fresh()->trashed())->toBeFalse()
        ->and($quotation->fresh()->status)->toBe(QuotationStatus::Draft);

    // Quotations only: no access to the lead pipeline.
    $this->actingAs(restrictedAdmin([$this->alpha], ['quotations.manage']));
    $this->get(adminUrl('quotations'))->assertOk();
    $this->get(adminUrl("quotations/{$quotation->id}"))->assertOk()->assertInertia(fn (Assert $page) => $page->where('lead.can_view', false));
    $this->get(adminUrl('leads'))->assertForbidden();
    $this->get(adminUrl("leads/{$lead->id}"))->assertForbidden();
    $this->get(adminUrl('inquiries'))->assertForbidden();
});

it('lets a super admin reach every agency', function () {
    $this->actingAs(superAdmin());

    $this->get(adminUrl("leads/{$this->theirs->lead->id}"))->assertOk();
    $this->getJson(adminUrl("inquiries/{$this->theirs->inquiry->id}"))->assertOk();
    $this->get(adminUrl("quotations/{$this->theirs->quotation->id}/pdf"))->assertOk();
    $this->get(adminUrl('leads'))->assertInertia(fn (Assert $page) => $page->has('leads.data', 2)->has('agencies', 2));
});

it('defines the route the inquiry notification links to', function () {
    expect(route('admin.leads.show', $this->mine->lead->id))->toEndWith('/admin/leads/'.$this->mine->lead->id);
});
