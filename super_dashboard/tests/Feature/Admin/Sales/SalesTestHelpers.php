<?php

/*
| Helpers shared by the Sales feature tests (required from each test file – tests/Pest.php is shared
| with the other modules and intentionally left untouched).
*/

use App\Enums\InquiryType;
use App\Enums\LeadStatus;
use App\Models\Agency;
use App\Models\Inquiry;
use App\Models\Lead;
use App\Models\Quotation;
use App\Models\User;

if (! function_exists('salesAgencies')) {
    /**
     * Two fully generated agencies selling different destinations.
     *
     * @return array{0: Agency, 1: Agency}
     */
    function salesAgencies(): array
    {
        $dubai = makeDestination('Dubai');
        $bali = makeDestination('Bali');

        return [
            makeAgency(['name' => 'Alpha Travel', 'destination_ids' => [$dubai->id], 'email' => 'hello@alpha.example', 'phone' => '+971 4 555 0100']),
            makeAgency(['name' => 'Beta Tours', 'destination_ids' => [$bali->id], 'theme' => 'nova-travel']),
        ];
    }

    function salesLead(Agency $agency, array $attributes = []): Lead
    {
        $lead = new Lead([
            'name' => 'Jane Traveller', 'email' => 'jane@example.com', 'phone' => '+44 20 7946 0000', 'status' => LeadStatus::New,
            'source' => 'website', 'destination' => 'Dubai', 'travel_date' => '2027-03-10', 'adults' => 2, 'children' => 1,
            ...$attributes,
        ]);
        $lead->agency_id = $agency->id;
        $lead->save();

        return $lead->fresh();
    }

    function salesInquiry(Agency $agency, array $attributes = [], ?Lead $lead = null): Inquiry
    {
        $inquiry = new Inquiry([
            'type' => InquiryType::Inquiry, 'name' => 'Jane Traveller', 'email' => 'jane@example.com', 'message' => 'Hello, we would like to visit in March.',
            'source_url' => 'https://alpha.example/packages/dubai-package-1', 'lead_id' => $lead?->id,
            ...$attributes,
        ]);
        $inquiry->agency_id = $agency->id;
        $inquiry->save();

        return $inquiry->fresh();
    }

    /** The first package the agency sells (master id). */
    function salesPackageId(Agency $agency): int
    {
        return (int) $agency->agencyPackages()->orderBy('id')->value('travel_package_id');
    }

    /**
     * A valid quotation form payload. Subtotal 3,200.00 → −10% = 2,880.00 → +5% tax = 3,024.00.
     *
     * @return array<string, mixed>
     */
    function quotationPayload(Agency $agency, array $overrides = []): array
    {
        return [
            'agency_id' => $agency->id,
            'travel_package_id' => salesPackageId($agency),
            'customer_name' => 'Jane Traveller',
            'customer_email' => 'jane@example.com',
            'customer_phone' => '+44 20 7946 0000',
            'destination' => 'Dubai',
            'package_title' => 'Dubai Package 1',
            'travel_start' => '2027-03-10',
            'travel_end' => '2027-03-14',
            'adults' => 2,
            'children' => 2,
            'adult_price' => 1000,
            'child_price' => 500,
            'currency' => 'USD',
            'hotels' => [['name' => 'Palm View Hotel', 'location' => 'Dubai Marina', 'nights' => 4, 'room_type' => 'Deluxe']],
            'activities' => ['Desert safari', 'Burj Khalifa visit'],
            'transfers' => ['Private airport transfers'],
            'items' => [['description' => 'Visa processing', 'quantity' => 4, 'unit_price' => 50]],
            'tax_rate' => 5,
            'discount_type' => 'percent',
            'discount_value' => 10,
            'valid_until' => now()->addDays(14)->toDateString(),
            'terms' => 'Prices are subject to availability.',
            'notes' => 'Early check-in requested.',
            ...$overrides,
        ];
    }

    /** Creates a quotation through the real endpoint and returns it. */
    function createQuotation(User $user, Agency $agency, array $overrides = []): Quotation
    {
        test()->actingAs($user)->post(adminUrl('quotations'), quotationPayload($agency, $overrides))->assertRedirect();

        return Quotation::query()->where('agency_id', $agency->id)->latest('id')->firstOrFail();
    }
}
