<?php

namespace App\Actions\Leads;

use App\Enums\InquiryType;
use App\Enums\LeadStatus;
use App\Events\InquiryReceived;
use App\Models\Agency;
use App\Models\Inquiry;
use App\Models\Lead;
use App\Site\TenantCatalog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Stores a website inquiry for ONE agency and turns it into (or attaches it to) a lead.
 * The agency always comes from the resolved tenant – never from user input.
 */
class SubmitInquiry
{
    /**
     * @param  array<string, mixed>  $data  validated form data
     * @param  array{ip?: ?string, user_agent?: ?string}  $meta
     */
    public function handle(Agency $agency, array $data, array $meta = []): Inquiry
    {
        // A package may only be attached if this agency actually sells it.
        $package = filled($data['package'] ?? null) ? (new TenantCatalog($agency))->find((string) $data['package']) : null;

        $inquiry = DB::transaction(function () use ($agency, $data, $meta, $package): Inquiry {
            $type = InquiryType::tryFrom((string) ($data['type'] ?? '')) ?? InquiryType::Inquiry;

            $inquiry = new Inquiry([
                'type' => $type,
                'travel_package_id' => $package?->id(),
                'package_title' => $package?->title(),
                'name' => $data['name'],
                'email' => filled($data['email'] ?? null) ? mb_strtolower($data['email']) : null,
                'phone' => $data['phone'] ?? null,
                'whatsapp' => $data['whatsapp'] ?? null,
                'destination' => $data['destination'] ?? $package?->destination()?->name,
                'travel_date' => $data['travel_date'] ?? null,
                'adults' => $data['adults'] ?? null,
                'children' => $data['children'] ?? null,
                'budget' => $data['budget'] ?? null,
                'message' => $data['message'] ?? null,
                'source_url' => Str::limit((string) ($data['source_url'] ?? ''), 990, '') ?: null,
                // Stored only as a salted hash: enough to spot abuse, not enough to identify a visitor.
                'ip_hash' => filled($meta['ip'] ?? null) ? hash_hmac('sha256', (string) $meta['ip'], (string) config('app.key')) : null,
                'user_agent' => Str::limit((string) ($meta['user_agent'] ?? ''), 480, '') ?: null,
            ]);
            $inquiry->agency_id = $agency->getKey();
            $inquiry->save();

            $lead = $this->matchOpenLead($agency, $inquiry) ?? $this->createLead($agency, $inquiry);

            $inquiry->forceFill(['lead_id' => $lead->id])->save();

            $lead->recordActivity(
                'inquiry_received',
                $type === InquiryType::QuotationRequest
                    ? 'Quotation requested'.($package ? ' for "'.$package->title().'"' : '')
                    : 'Inquiry received'.($package ? ' about "'.$package->title().'"' : ''),
                ['inquiry_id' => $inquiry->id],
            );

            return $inquiry;
        });

        InquiryReceived::dispatch($inquiry);

        return $inquiry;
    }

    /** A returning visitor with an open lead gets their new inquiry added to it instead of a duplicate. */
    private function matchOpenLead(Agency $agency, Inquiry $inquiry): ?Lead
    {
        if (blank($inquiry->email)) {
            return null;
        }

        return Lead::query()->withoutGlobalScopes()
            ->where('agency_id', $agency->getKey())
            ->whereNull('deleted_at')
            ->where('email', $inquiry->email)
            ->whereNotIn('status', [LeadStatus::Converted, LeadStatus::Closed])
            ->where('created_at', '>=', now()->subDays(90))
            ->latest()->first();
    }

    private function createLead(Agency $agency, Inquiry $inquiry): Lead
    {
        $lead = new Lead([
            'name' => $inquiry->name,
            'email' => $inquiry->email,
            'phone' => $inquiry->phone,
            'whatsapp' => $inquiry->whatsapp,
            'status' => LeadStatus::New,
            'source' => 'website',
            'travel_package_id' => $inquiry->travel_package_id,
            'destination' => $inquiry->destination,
            'travel_date' => $inquiry->travel_date,
            'adults' => $inquiry->adults,
            'children' => $inquiry->children,
            'budget' => $inquiry->budget,
            'last_activity_at' => now(),
        ]);
        $lead->agency_id = $agency->getKey();
        $lead->save();

        $lead->recordActivity('created', 'Lead created from a website inquiry');

        return $lead;
    }
}
