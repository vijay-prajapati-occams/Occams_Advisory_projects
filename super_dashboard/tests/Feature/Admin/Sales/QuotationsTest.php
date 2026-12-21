<?php

use App\Enums\LeadStatus;
use App\Enums\QuotationStatus;
use App\Mail\QuotationMail;
use App\Models\AgencyPackage;
use App\Models\AgencyPackageOverride;
use App\Models\AuditLog;
use App\Models\MediaAsset;
use App\Models\Quotation;
use App\Models\TravelPackage;
use App\Services\Quotations\QuotationDocument;
use App\Services\Quotations\QuotationNumberGenerator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

require_once __DIR__.'/SalesTestHelpers.php';

it('creates a draft quotation with server-side totals, items and a snapshot', function () {
    [$alpha] = salesAgencies();
    $admin = superAdmin();
    $lead = salesLead($alpha);

    // Totals posted by the browser are ignored – only the server calculation counts.
    $this->actingAs($admin)->post(adminUrl('quotations'), quotationPayload($alpha, [
        'lead_id' => $lead->id, 'total' => 1, 'subtotal' => 1, 'discount_amount' => 9999, 'tax_amount' => 0,
    ]))->assertRedirect()->assertSessionHasNoErrors();

    $quotation = Quotation::with('items')->firstOrFail();

    expect($quotation->number)->toBe('Q-'.now()->format('Y').'-0001')
        ->and($quotation->version)->toBe(1)
        ->and($quotation->status)->toBe(QuotationStatus::Draft)
        ->and($quotation->agency_id)->toBe($alpha->id)
        ->and($quotation->lead_id)->toBe($lead->id)
        ->and($quotation->created_by)->toBe($admin->id)
        ->and($quotation->subtotal)->toBe('3200.00')
        ->and($quotation->discount_amount)->toBe('320.00')
        ->and($quotation->tax_amount)->toBe('144.00')
        ->and($quotation->total)->toBe('3024.00')
        ->and($quotation->hotels[0]['name'])->toBe('Palm View Hotel')
        ->and($quotation->activities)->toBe(['Desert safari', 'Burj Khalifa visit'])
        ->and($quotation->items)->toHaveCount(1)
        ->and($quotation->items[0]->total)->toBe('200.00');

    expect($quotation->snapshot['agency'])->toMatchArray(['id' => $alpha->id, 'name' => 'Alpha Travel', 'email' => 'hello@alpha.example', 'phone' => '+971 4 555 0100', 'whatsapp' => null])
        ->and($quotation->snapshot['agency']['tokens'])->toHaveKeys(['primary', 'accent', 'secondary'])
        ->and($quotation->snapshot['package'])->toMatchArray(['id' => salesPackageId($alpha), 'title' => 'Dubai Package 1', 'summary' => 'Short description of Dubai Package 1.'])
        ->and($quotation->snapshot['calculation'])->toMatchArray(['subtotal' => 3200, 'discount_amount' => 320, 'taxable_amount' => 2880, 'tax_amount' => 144, 'total' => 3024, 'currency' => 'USD']);

    expect(AuditLog::where('action', 'quotation.created')->where('subject_id', $quotation->id)->where('agency_id', $alpha->id)->where('user_id', $admin->id)->exists())->toBeTrue()
        ->and($lead->activities()->where('type', 'quotation_created')->exists())->toBeTrue();

    $this->get(adminUrl("quotations/{$quotation->id}"))->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('Quotations/Show')
        ->where('quotation.reference', $quotation->number)
        ->where('quotation.total', 3024)
        ->where('lead.id', $lead->id)
        ->where('can.edit', true)->where('can.revise', false)
        ->has('versions', 1));
});

it('validates the quotation form', function () {
    [$alpha, $beta] = salesAgencies();
    $this->actingAs(superAdmin());

    $this->post(adminUrl('quotations'), quotationPayload($alpha, [
        'customer_name' => '', 'customer_email' => 'not-an-email', 'adults' => 0, 'adult_price' => -5, 'currency' => 'XXX',
        'travel_end' => '2027-03-01', 'discount_type' => 'percent', 'discount_value' => 150, 'tax_rate' => 101,
        'items' => [['description' => '', 'quantity' => 0, 'unit_price' => 10]],
    ]))->assertSessionHasErrors(['customer_name', 'customer_email', 'adults', 'adult_price', 'currency', 'travel_end', 'discount_value', 'tax_rate', 'items.0.description', 'items.0.quantity']);

    // A package another agency sells cannot be quoted, nor can a lead of another agency be linked.
    $this->post(adminUrl('quotations'), quotationPayload($alpha, ['travel_package_id' => salesPackageId($beta)]))->assertSessionHasErrors('travel_package_id');
    $this->post(adminUrl('quotations'), quotationPayload($alpha, ['lead_id' => salesLead($beta)->id]))->assertSessionHasErrors('lead_id');
    $this->post(adminUrl('quotations'), quotationPayload($alpha, ['agency_id' => 999999]))->assertSessionHasErrors('agency_id');

    expect(Quotation::count())->toBe(0);

    // Blank repeater rows are dropped rather than rejected.
    $this->post(adminUrl('quotations'), quotationPayload($alpha, [
        'hotels' => [['name' => '', 'location' => '', 'nights' => null, 'room_type' => '']], 'activities' => ['', '  '], 'items' => [['description' => '', 'quantity' => 1, 'unit_price' => 0]],
    ]))->assertSessionHasNoErrors();

    $quotation = Quotation::with('items')->firstOrFail();
    expect($quotation->hotels)->toBe([])->and($quotation->activities)->toBe([])->and($quotation->items)->toHaveCount(0)->and($quotation->subtotal)->toBe('3000.00');
});

it('numbers quotations per agency and never reuses a number', function () {
    [$alpha, $beta] = salesAgencies();
    $admin = superAdmin();
    $year = now()->format('Y');

    $first = createQuotation($admin, $alpha);
    $second = createQuotation($admin, $alpha);
    $other = createQuotation($admin, $beta);

    expect($first->number)->toBe("Q-$year-0001")
        ->and($second->number)->toBe("Q-$year-0002")
        ->and($other->number)->toBe("Q-$year-0001");

    // A deleted draft keeps its number reserved.
    $this->delete(adminUrl("quotations/{$second->id}"))->assertRedirect(route('admin.quotations.index'));
    expect(Quotation::find($second->id))->toBeNull()
        ->and(createQuotation($admin, $alpha)->number)->toBe("Q-$year-0003");

    // The generator serialises on the agency row, so it insists on a transaction.
    DB::rollBack();
    try {
        expect(fn () => app(QuotationNumberGenerator::class)->next($alpha))->toThrow(LogicException::class);
    } finally {
        DB::beginTransaction();
    }
});

it('prefills the form from a lead and from the agency\'s effective package price', function () {
    [$alpha, $beta] = salesAgencies();
    $packageId = salesPackageId($alpha);

    TravelPackage::whereKey($packageId)->update([
        'accommodation' => [['name' => 'Marina Bay Hotel', 'category' => '5 star', 'location' => 'Dubai Marina', 'nights' => 3, 'room_type' => 'Sea View Room']],
        'transfers' => 'Private transfers throughout.', 'terms' => 'Master terms.', 'cancellation_policy' => 'Free cancellation up to 30 days.',
    ]);
    $assignment = AgencyPackage::where('agency_id', $alpha->id)->where('travel_package_id', $packageId)->firstOrFail();
    AgencyPackageOverride::create(['agency_package_id' => $assignment->id, 'agency_id' => $alpha->id, 'price' => 777.5, 'title' => 'Alpha Dubai Special']);

    $lead = salesLead($alpha, ['travel_package_id' => $packageId, 'adults' => 3, 'children' => 1]);

    $this->actingAs(superAdmin());

    $this->get(adminUrl('quotations/create?lead='.$lead->id))->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('Quotations/Form')
        ->where('mode', 'create')
        ->where('quotation.agency_id', $alpha->id)
        ->where('quotation.lead_id', $lead->id)
        ->where('quotation.customer_name', 'Jane Traveller')
        ->where('quotation.customer_email', 'jane@example.com')
        ->where('quotation.adults', 3)->where('quotation.children', 1)
        ->where('quotation.travel_start', '2027-03-10')
        ->where('quotation.travel_package_id', $packageId)
        ->where('quotation.package_title', 'Alpha Dubai Special')
        ->where('quotation.adult_price', 777.5)                       // the agency's override, not the master price
        ->where('quotation.hotels.0.name', 'Marina Bay Hotel')
        ->where('quotation.transfers.0', 'Private transfers throughout.')
        ->where('quotation.terms', "Master terms.\n\nFree cancellation up to 30 days.")
        ->where('packages', fn ($packages) => collect($packages)->pluck('title')->contains('Alpha Dubai Special')
            && ! collect($packages)->pluck('title')->contains('Bali Package 1')));

    // The JSON endpoints behind the package picker.
    $this->getJson(adminUrl('quotations/packages?agency='.$beta->id))->assertOk()
        ->assertJsonCount(3, 'packages')->assertJsonPath('packages.0.title', 'Bali Package 1');

    $this->getJson(adminUrl("quotations/prefill?agency={$alpha->id}&package={$packageId}"))->assertOk()
        ->assertJsonPath('package.title', 'Alpha Dubai Special')
        ->assertJsonPath('package.adult_price', 777.5)
        ->assertJsonPath('package.activities.0', 'Airport transfer');

    // Another agency's package is not available through this agency.
    $this->getJson(adminUrl("quotations/prefill?agency={$alpha->id}&package=".salesPackageId($beta)))->assertNotFound();
});

it('edits a quotation only while it is a draft', function () {
    [$alpha] = salesAgencies();
    $admin = superAdmin();
    $quotation = createQuotation($admin, $alpha);

    $this->get(adminUrl("quotations/{$quotation->id}/edit"))->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('Quotations/Form')->where('mode', 'edit')->where('quotation.adult_price', 1000)->has('quotation.items', 1));

    $payload = quotationPayload($alpha, ['adults' => 3, 'discount_type' => 'fixed', 'discount_value' => 100, 'tax_rate' => 0, 'items' => []]);
    unset($payload['agency_id']);

    $this->put(adminUrl("quotations/{$quotation->id}"), $payload)->assertRedirect(route('admin.quotations.show', $quotation))->assertSessionHasNoErrors();

    $quotation->refresh();
    expect($quotation->subtotal)->toBe('4000.00')
        ->and($quotation->discount_amount)->toBe('100.00')
        ->and($quotation->total)->toBe('3900.00')
        ->and($quotation->items()->count())->toBe(0)
        ->and($quotation->snapshot['calculation']['total'])->toEqual(3900)
        ->and(AuditLog::where('action', 'quotation.updated')->where('subject_id', $quotation->id)->exists())->toBeTrue();

    // The agency of a quotation can never be changed.
    $this->put(adminUrl("quotations/{$quotation->id}"), [...$payload, 'agency_id' => $alpha->id])->assertSessionHasErrors('agency_id');

    $this->post(adminUrl("quotations/{$quotation->id}/sent"))->assertRedirect();

    $this->get(adminUrl("quotations/{$quotation->id}/edit"))->assertRedirect(route('admin.quotations.show', $quotation));
    $this->put(adminUrl("quotations/{$quotation->id}"), [...$payload, 'adults' => 9])->assertRedirect()->assertSessionHas('error');
    $this->delete(adminUrl("quotations/{$quotation->id}"))->assertSessionHas('error');

    expect($quotation->fresh()->adults)->toBe(3)->and($quotation->fresh()->total)->toBe('3900.00');
});

it('renders the preview and a real branded PDF', function () {
    [$alpha] = salesAgencies();
    $quotation = createQuotation(superAdmin(), $alpha);

    $preview = $this->get(adminUrl("quotations/{$quotation->id}/preview"))->assertOk();
    expect($preview->headers->get('content-type'))->toContain('text/html');
    $preview->assertSee('QUOTATION')->assertSee($quotation->number)->assertSee('Alpha Travel')->assertSee('Jane Traveller')
        ->assertSee('Palm View Hotel')->assertSee('Visa processing')
        ->assertSee('USD 3,200.00')->assertSee('USD 320.00')->assertSee('USD 144.00')->assertSee('USD 3,024.00')
        ->assertSee('hello@alpha.example')->assertSee('+971 4 555 0100')
        ->assertDontSee('WhatsApp')                                    // the agency never provided one
        ->assertDontSee('<script', false)->assertDontSee('http://', false)->assertDontSee('https://', false);

    $response = $this->get(adminUrl("quotations/{$quotation->id}/pdf"))->assertOk();

    expect($response->headers->get('content-type'))->toBe('application/pdf')
        ->and($response->headers->get('content-disposition'))->toContain('attachment')->toContain(strtolower($quotation->number).'.pdf')
        ->and(substr($response->getContent(), 0, 5))->toBe('%PDF-')
        ->and(strlen($response->getContent()))->toBeGreaterThan(8000);

    expect(AuditLog::where('action', 'quotation.pdf_downloaded')->where('subject_id', $quotation->id)->exists())->toBeTrue();
});

it('embeds raster logos as data URIs and falls back to the agency name for SVG logos', function () {
    [$alpha, $beta] = salesAgencies();
    $admin = superAdmin();

    $image = imagecreatetruecolor(240, 80);
    imagefill($image, 0, 0, imagecolorallocate($image, 15, 36, 64));
    ob_start();
    imagepng($image);
    Storage::disk('public')->put('media/test/logo.png', ob_get_clean());
    Storage::disk('public')->put('media/test/logo.svg', '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 10 10"><rect width="10" height="10"/></svg>');

    $png = MediaAsset::create(['disk' => 'public', 'path' => 'media/test/logo.png', 'filename' => 'logo.png', 'mime_type' => 'image/png', 'kind' => 'image', 'size' => 500, 'width' => 240, 'height' => 80]);
    $svg = MediaAsset::create(['disk' => 'public', 'path' => 'media/test/logo.svg', 'filename' => 'logo.svg', 'mime_type' => 'image/svg+xml', 'kind' => 'image', 'size' => 100]);

    $alpha->branding()->updateOrCreate([], ['logo_media_id' => $png->id]);
    $beta->branding()->updateOrCreate([], ['logo_media_id' => $svg->id]);

    $withPng = createQuotation($admin, $alpha->fresh());
    $withSvg = createQuotation($admin, $beta->fresh(), ['destination' => 'Bali', 'package_title' => 'Bali Package 1']);

    expect($withPng->snapshot['agency']['logo'])->toMatchArray(['media_id' => $png->id, 'mime_type' => 'image/png']);

    $document = app(QuotationDocument::class);

    expect($document->html($withPng))->toContain('<img src="data:image/png;base64,')
        ->and($document->html($withSvg))->not->toContain('<img')->toContain('class="brand-name">Beta Tours');

    foreach ([$withPng, $withSvg] as $quotation) {
        expect(substr($document->pdf($quotation), 0, 5))->toBe('%PDF-');
    }

    // A logo file that has disappeared never breaks the document.
    Storage::disk('public')->delete('media/test/logo.png');
    expect($document->html($withPng))->not->toContain('<img')->toContain('class="brand-name">Alpha Travel');
});

it('marks a quotation as sent, moves the lead and records the history', function () {
    [$alpha] = salesAgencies();
    $admin = superAdmin();
    $lead = salesLead($alpha);
    $quotation = createQuotation($admin, $alpha, ['lead_id' => $lead->id]);

    $this->post(adminUrl("quotations/{$quotation->id}/sent"))->assertRedirect()->assertSessionHas('success');

    $quotation->refresh();
    $lead->refresh();

    expect($quotation->status)->toBe(QuotationStatus::Sent)
        ->and($quotation->sent_at)->not->toBeNull()
        ->and($lead->status)->toBe(LeadStatus::QuotationSent)
        ->and($lead->activities()->where('type', 'quotation_sent')->count())->toBe(1)
        ->and($lead->activities()->where('type', 'quotation_sent')->first()->meta['quotation_id'])->toBe($quotation->id)
        ->and($lead->activities()->where('type', 'status_changed')->first()->meta)->toMatchArray(['from' => 'new', 'to' => 'quotation_sent'])
        ->and(AuditLog::where('action', 'quotation.sent')->where('subject_id', $quotation->id)->exists())->toBeTrue();

    // Marking it sent again changes nothing.
    $sentAt = $quotation->sent_at;
    $this->post(adminUrl("quotations/{$quotation->id}/sent"))->assertRedirect();
    expect($quotation->fresh()->sent_at->eq($sentAt))->toBeTrue()
        ->and($lead->activities()->where('type', 'quotation_sent')->count())->toBe(1);

    $this->patch(adminUrl("quotations/{$quotation->id}/status"), ['status' => 'accepted'])->assertSessionHas('success');
    expect($quotation->fresh()->status)->toBe(QuotationStatus::Accepted)
        ->and($lead->activities()->where('type', 'quotation_accepted')->exists())->toBeTrue();

    $this->patch(adminUrl("quotations/{$quotation->id}/status"), ['status' => 'expired'])->assertSessionHas('error');
    $this->patch(adminUrl("quotations/{$quotation->id}/status"), ['status' => 'draft'])->assertSessionHasErrors('status');
    expect($quotation->fresh()->status)->toBe(QuotationStatus::Accepted);

    $draft = createQuotation($admin, $alpha);
    $this->patch(adminUrl("quotations/{$draft->id}/status"), ['status' => 'expired'])->assertSessionHas('success');
    expect($draft->fresh()->status)->toBe(QuotationStatus::Expired);
    $this->post(adminUrl("quotations/{$draft->id}/sent"))->assertSessionHas('error');
});

it('revises a sent quotation into a new draft version', function () {
    [$alpha] = salesAgencies();
    $admin = superAdmin();
    $original = createQuotation($admin, $alpha);

    // Drafts are edited, not revised.
    $this->post(adminUrl("quotations/{$original->id}/revise"))->assertSessionHas('error');
    expect(Quotation::count())->toBe(1);

    $this->post(adminUrl("quotations/{$original->id}/sent"));
    $this->post(adminUrl("quotations/{$original->id}/revise"))->assertRedirect()->assertSessionHas('success');

    $revision = Quotation::where('revision_of_id', $original->id)->with('items')->firstOrFail();
    $original->refresh();

    expect($original->status)->toBe(QuotationStatus::Revised)
        ->and($revision->number)->toBe($original->number)
        ->and($revision->version)->toBe(2)
        ->and($revision->reference())->toBe($original->number.'-R2')
        ->and($revision->status)->toBe(QuotationStatus::Draft)
        ->and($revision->sent_at)->toBeNull()
        ->and($revision->total)->toBe('3024.00')
        ->and($revision->items)->toHaveCount(1)
        ->and($revision->customer_name)->toBe($original->customer_name)
        ->and(AuditLog::where('action', 'quotation.revised')->where('subject_id', $revision->id)->exists())->toBeTrue();

    // Both versions are listed on the detail page; the old one cannot be revised twice.
    $this->get(adminUrl("quotations/{$revision->id}"))->assertInertia(fn (Assert $page) => $page
        ->has('versions', 2)->where('versions.0.version', 2)->where('versions.0.is_current', true)->where('versions.1.status', 'revised'));
    $this->post(adminUrl("quotations/{$original->id}/revise"))->assertSessionHas('error');
    expect(Quotation::count())->toBe(2);

    // Discarding the draft revision re-opens the version it replaced; the next revision is v3.
    $this->delete(adminUrl("quotations/{$revision->id}"))->assertRedirect();
    expect($original->fresh()->status)->toBe(QuotationStatus::Sent);

    $this->post(adminUrl("quotations/{$original->id}/revise"))->assertSessionHas('success');
    expect(Quotation::where('revision_of_id', $original->id)->firstOrFail()->version)->toBe(3);
});

it('keeps stored quotations and their documents unchanged when prices or branding change later', function () {
    [$alpha] = salesAgencies();
    $admin = superAdmin();
    $quotation = createQuotation($admin, $alpha);

    $document = app(QuotationDocument::class);
    $before = ['row' => $quotation->fresh()->only(['adult_price', 'subtotal', 'discount_amount', 'tax_amount', 'total', 'package_title', 'snapshot']), 'html' => $document->html($quotation->fresh())];

    // The agency rebrands, changes its contact details and reprices the package…
    $alpha->update(['name' => 'Omega Voyages', 'email' => 'new@omega.example', 'phone' => '+1 000 000 0000']);
    $alpha->branding()->updateOrCreate([], ['tokens' => ['primary' => '#ff0000', 'accent' => '#00ff00']]);
    TravelPackage::whereKey($quotation->travel_package_id)->update(['starting_price' => 99999, 'title' => 'Completely Renamed Package', 'short_description' => 'New summary.']);
    $assignment = AgencyPackage::where('agency_id', $alpha->id)->where('travel_package_id', $quotation->travel_package_id)->firstOrFail();
    AgencyPackageOverride::create(['agency_package_id' => $assignment->id, 'agency_id' => $alpha->id, 'price' => 55555]);

    $fresh = Quotation::findOrFail($quotation->id);

    expect($fresh->only(['adult_price', 'subtotal', 'discount_amount', 'tax_amount', 'total', 'package_title', 'snapshot']))->toEqual($before['row'])
        ->and($fresh->snapshot['agency']['name'])->toBe('Alpha Travel')
        ->and($fresh->snapshot['package']['title'])->toBe('Dubai Package 1')
        ->and($document->html($fresh))->toBe($before['html']);

    $this->actingAs($admin)->get(adminUrl("quotations/{$quotation->id}/preview"))
        ->assertSee('Alpha Travel')->assertSee('hello@alpha.example')->assertSee('USD 3,024.00')->assertSee('Short description of Dubai Package 1.')
        ->assertDontSee('Omega Voyages')->assertDontSee('new@omega.example')->assertDontSee('#ff0000')->assertDontSee('Completely Renamed Package');

    expect($document->filename($fresh))->toBe('alpha-travel-'.strtolower($quotation->number).'.pdf')
        ->and(substr($document->pdf($fresh), 0, 5))->toBe('%PDF-');

    // A NEW quotation picks up the new identity.
    $next = createQuotation($admin, $alpha->fresh());
    expect($next->snapshot['agency']['name'])->toBe('Omega Voyages')->and($next->snapshot['agency']['tokens']['primary'])->toBe('#ff0000');
});

it('queues the quotation e-mail with the PDF attached and marks it as sent', function () {
    Mail::fake();

    [$alpha] = salesAgencies();
    $admin = superAdmin();
    $lead = salesLead($alpha);
    $quotation = createQuotation($admin, $alpha, ['lead_id' => $lead->id]);

    $this->post(adminUrl("quotations/{$quotation->id}/email"), ['message' => 'Here is the offer we discussed.'])->assertRedirect()->assertSessionHas('success');

    Mail::assertQueued(QuotationMail::class, function (QuotationMail $mail) use ($quotation) {
        $attachments = $mail->attachments();
        $pdf = $attachments[0]->attachWith(fn () => null, fn ($data) => $data());

        return $mail->hasTo('jane@example.com')
            && $mail->hasReplyTo('hello@alpha.example')
            && $mail->hasSubject("Your quotation {$quotation->number} from Alpha Travel")
            && $mail->quotation->is($quotation)
            && count($attachments) === 1
            && $attachments[0]->as === 'alpha-travel-'.strtolower($quotation->number).'.pdf'
            && $attachments[0]->mime === 'application/pdf'
            && str_starts_with($pdf, '%PDF-') && strlen($pdf) > 8000;
    });
    Mail::assertQueuedCount(1);

    $mail = new QuotationMail($quotation->fresh(), 'Here is the offer we discussed.');
    $mail->assertSeeInHtml('Here is the offer we discussed.')->assertSeeInHtml('USD 3,024.00')->assertSeeInText($quotation->number);

    expect($quotation->fresh()->status)->toBe(QuotationStatus::Sent)
        ->and($quotation->fresh()->sent_at)->not->toBeNull()
        ->and($lead->fresh()->status)->toBe(LeadStatus::QuotationSent)
        ->and($lead->activities()->where('type', 'quotation_sent')->first()->meta['channel'])->toBe('email')
        ->and(AuditLog::where('action', 'quotation.emailed')->where('subject_id', $quotation->id)->exists())->toBeTrue();
});

it('refuses to e-mail a quotation without a customer e-mail address', function () {
    Mail::fake();

    [$alpha, $beta] = salesAgencies();
    $admin = superAdmin();

    $quotation = createQuotation($admin, $alpha, ['customer_email' => null]);
    $this->post(adminUrl("quotations/{$quotation->id}/email"))->assertSessionHasErrors('customer_email');

    Mail::assertNothingQueued();
    expect($quotation->fresh()->status)->toBe(QuotationStatus::Draft);

    // No agency e-mail → no reply-to header.
    $noReply = createQuotation($admin, $beta, ['destination' => 'Bali']);
    $this->post(adminUrl("quotations/{$noReply->id}/email"))->assertSessionHasNoErrors();
    Mail::assertQueued(QuotationMail::class, fn (QuotationMail $mail) => $mail->envelope()->replyTo === [] && $mail->hasTo('jane@example.com'));

    // A superseded quotation is never e-mailed.
    $this->post(adminUrl("quotations/{$noReply->id}/revise"));
    $this->post(adminUrl("quotations/{$noReply->id}/email"))->assertSessionHas('error');
    Mail::assertQueuedCount(1);
});

it('lists quotations with search, filters and sorting', function () {
    [$alpha, $beta] = salesAgencies();
    $admin = superAdmin();

    $first = createQuotation($admin, $alpha, ['customer_name' => 'Alice Adams']);
    $second = createQuotation($admin, $alpha, ['customer_name' => 'Bob Brown', 'adult_price' => 5000]);
    $third = createQuotation($admin, $beta, ['customer_name' => 'Carla Cruz', 'destination' => 'Bali', 'package_title' => 'Bali Package 1']);
    $this->post(adminUrl("quotations/{$second->id}/sent"));

    $this->get(adminUrl('quotations'))->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('Quotations/Index')->has('quotations.data', 3)
        ->where('counts.draft', 2)->where('counts.sent', 1));

    $this->get(adminUrl('quotations?search=bob'))->assertInertia(fn (Assert $page) => $page->has('quotations.data', 1)->where('quotations.data.0.id', $second->id));
    // Numbers are per agency: 0001 exists once for each agency, 0002 only for Alpha Travel.
    $this->get(adminUrl('quotations?search='.$first->number))->assertInertia(fn (Assert $page) => $page->has('quotations.data', 2));
    $this->get(adminUrl('quotations?search='.$second->number))->assertInertia(fn (Assert $page) => $page->has('quotations.data', 1)->where('quotations.data.0.reference', $second->number));
    $this->get(adminUrl('quotations?status=sent'))->assertInertia(fn (Assert $page) => $page->has('quotations.data', 1)->where('quotations.data.0.status', 'sent'));
    $this->get(adminUrl('quotations?agency='.$beta->id))->assertInertia(fn (Assert $page) => $page->has('quotations.data', 1)->where('quotations.data.0.id', $third->id));
    $this->get(adminUrl('quotations?sort=total&direction=desc'))->assertInertia(fn (Assert $page) => $page
        ->where('quotations.data.0.id', $second->id)->where('quotations.data.0.total', 10584));   // (2×5000 + 2×500 + 200) −10% +5%
});
