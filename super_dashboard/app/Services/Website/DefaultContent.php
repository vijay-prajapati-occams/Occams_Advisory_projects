<?php

namespace App\Services\Website;

use App\Enums\PageType;
use App\Models\Agency;
use App\Models\Destination;
use App\Models\MediaAsset;
use Illuminate\Support\Collection;

/**
 * The approved, generic starter content every new website is generated with.
 *
 * Rules this class must keep:
 *  - Only describes how a travel agency typically works. It never invents facts about THIS
 *    agency: no addresses, phone numbers, testimonials, awards, certifications or statistics.
 *  - Figures are live counts ({packages}, {destinations}) taken from real data.
 *  - Testimonials are not generated at all; legal pages are review-required draft placeholders.
 *  - Everything is editable afterwards in the page builder.
 */
class DefaultContent
{
    /**
     * @param  Collection<int, Destination>  $destinations  agency destinations, primary first
     * @param  Collection<int, MediaAsset>  $gallery  images from the assigned packages
     * @return list<array{type: PageType, title: string, slug: string, publish: bool, requires_review: bool, show_in_sitemap: bool, seo_title?: ?string, seo_description?: ?string, sections: list<array{type: string, data: array}>}>
     */
    public function pages(Agency $agency, Collection $destinations, Collection $gallery): array
    {
        $where = $this->placeNames($destinations);
        $heroImage = $destinations->first()?->heroMedia?->id;

        return [
            [
                'type' => PageType::Home, 'title' => 'Home', 'slug' => '', 'publish' => true,
                'requires_review' => false, 'show_in_sitemap' => true,
                'sections' => $this->homeSections($agency, $destinations, $gallery, $where),
            ],
            [
                'type' => PageType::Packages, 'title' => 'Travel Packages', 'slug' => 'packages', 'publish' => true,
                'requires_review' => false, 'show_in_sitemap' => true,
                'seo_description' => "Browse {$agency->name} travel packages to $where — compare itineraries, durations and starting prices.",
                'sections' => [
                    ['type' => 'custom_banner', 'data' => [
                        'image' => $heroImage,
                        'eyebrow' => 'Travel packages',
                        'heading' => "Journeys to $where",
                        'subheading' => 'Compare itineraries, durations and starting prices — then ask us to tailor one to you.',
                        'height' => 'short',
                    ]],
                ],
            ],
            [
                'type' => PageType::About, 'title' => 'About Us', 'slug' => 'about', 'publish' => true,
                'requires_review' => false, 'show_in_sitemap' => true,
                'sections' => [
                    ['type' => 'custom_banner', 'data' => [
                        'image' => $destinations->get(1)?->heroMedia?->id ?? $heroImage,
                        'eyebrow' => 'About us',
                        'heading' => $agency->name,
                        'subheading' => $agency->tagline ?: "Travel planning for $where, done with care.",
                        'height' => 'medium',
                    ]],
                    ['type' => 'about_us', 'data' => [
                        'eyebrow' => 'Our story',
                        'heading' => 'Who we are',
                        'image' => $gallery->get(0)?->id ?? $heroImage,
                        'image_secondary' => $gallery->get(1)?->id,
                        'cta_label' => 'Get in touch',
                        'cta_url' => '/contact',
                    ]],
                    ['type' => 'why_choose_us', 'data' => $this->whyChooseUs($gallery->get(2)?->id)],
                    ['type' => 'services', 'data' => $this->services()],
                    ['type' => 'call_to_action', 'data' => $this->callToAction($heroImage)],
                ],
            ],
            [
                'type' => PageType::Contact, 'title' => 'Contact Us', 'slug' => 'contact', 'publish' => true,
                'requires_review' => false, 'show_in_sitemap' => true,
                'sections' => [
                    ['type' => 'contact_form', 'data' => [
                        'eyebrow' => 'Contact us',
                        'heading' => 'Tell us about your trip',
                        'subheading' => 'Share your dates, group size and ideas. We will reply with suggestions and a detailed quotation.',
                        'show_contact_details' => true,
                    ]],
                    ['type' => 'whatsapp_cta', 'data' => [
                        'heading' => 'Prefer to chat?',
                        'subheading' => 'Message us on WhatsApp and we will pick up the conversation there.',
                    ]],
                    ['type' => 'faqs', 'data' => $this->faqs()],
                ],
            ],
            $this->legalPage('Privacy Policy', 'privacy-policy', [
                'What personal information you collect through inquiry forms and why',
                'How that information is stored, who it is shared with and for how long it is kept',
                'How visitors can access, correct or delete their information',
                'Cookies and analytics used on this website',
                'How to contact you about privacy questions',
            ]),
            $this->legalPage('Terms & Conditions', 'terms-and-conditions', [
                'How bookings are confirmed and what a quotation includes',
                'Payment schedule, accepted payment methods and currency',
                'Changes to itineraries, prices or services by you or your suppliers',
                'Traveller responsibilities: passports, visas, insurance and health requirements',
                'Limits of liability and the law that governs your agreements',
            ]),
            $this->legalPage('Cancellation Policy', 'cancellation-policy', [
                'Cancellation charges by number of days before departure',
                'How refunds are processed and how long they take',
                'Non-refundable components such as flights, visas or peak-season stays',
                'Rules for amending travel dates or traveller names',
                'What happens if you or a supplier must cancel a trip',
            ]),
            [
                'type' => PageType::ThankYou, 'title' => 'Thank You', 'slug' => 'thank-you', 'publish' => true,
                'requires_review' => false, 'show_in_sitemap' => false,
                'sections' => [
                    ['type' => 'rich_text', 'data' => [
                        'heading' => 'Thank you — we have received your inquiry',
                        'body' => '<p>Our team will review your request and get back to you with suggestions and a quotation.</p><p>In the meantime, feel free to keep exploring our travel packages.</p>',
                        'width' => 'narrow',
                    ]],
                    ['type' => 'travel_packages', 'data' => [
                        'eyebrow' => 'Keep exploring',
                        'heading' => 'Popular packages',
                        'source' => 'featured',
                        'limit' => 3,
                    ]],
                ],
            ],
        ];
    }

    /** "Dubai", "Dubai & Thailand", "Dubai, Thailand & Bali" (more than three: "Dubai, Thailand & beyond"). */
    public function placeNames(Collection $destinations): string
    {
        $names = $destinations->pluck('name')->values();

        return match (true) {
            $names->isEmpty() => 'your next destination',
            $names->count() === 1 => $names[0],
            $names->count() === 2 => "{$names[0]} & {$names[1]}",
            $names->count() === 3 => "{$names[0]}, {$names[1]} & {$names[2]}",
            default => "{$names[0]}, {$names[1]} & beyond",
        };
    }

    private function homeSections(Agency $agency, Collection $destinations, Collection $gallery, string $where): array
    {
        $slides = $destinations->take(3)->values()->map(function (Destination $destination, int $i) use ($agency, $where): array {
            $first = $i === 0;

            return [
                'image' => $destination->heroMedia?->id,
                'eyebrow' => $first ? $agency->name : $destination->displayName(),
                'heading' => $first
                    ? ($agency->tagline ?: "Discover $where, beautifully planned")
                    : ($destination->tagline ?: "Experience {$destination->name}"),
                'subheading' => $first
                    ? ($agency->short_description ?: 'Hand-picked itineraries, comfortable stays and local experiences — shaped around the way you like to travel.')
                    : (string) $destination->summary,
                'cta_label' => $first ? 'Explore packages' : "View {$destination->name} packages",
                'cta_url' => $first ? '/packages' : '/packages?destination='.$destination->slug,
            ];
        })->all();

        if ($slides === []) {
            $slides[] = [
                'image' => null,
                'eyebrow' => $agency->name,
                'heading' => $agency->tagline ?: 'Journeys, beautifully planned',
                'subheading' => (string) $agency->short_description,
                'cta_label' => 'Explore packages',
                'cta_url' => '/packages',
            ];
        }

        return [
            ['type' => 'hero_slider', 'data' => ['slides' => $slides, 'autoplay' => true, 'interval' => 7, 'overlay' => 'medium']],
            ['type' => 'destination_search', 'data' => [
                'heading' => 'Where would you like to go?',
                'subheading' => 'Search our packages by destination, trip length and budget.',
                'show_duration' => true,
                'show_budget' => true,
            ]],
            ['type' => 'featured_destinations', 'data' => [
                'eyebrow' => 'Destinations',
                'heading' => $destinations->count() > 1 ? 'Places we know best' : "Discover {$destinations->first()?->name}",
                'subheading' => 'We focus on a small number of destinations so every recommendation comes from real familiarity.',
                'source' => 'auto',
                'limit' => 6,
            ]],
            ['type' => 'travel_packages', 'data' => [
                'eyebrow' => 'Popular packages',
                'heading' => 'Journeys our travellers ask for most',
                'subheading' => 'Each package is a starting point. Tell us what you would change and we will tailor it.',
                'source' => 'collection',
                'collection' => 'popular',
                'limit' => 6,
                'layout' => 'grid',
                'cta_label' => 'View all packages',
                'cta_url' => '/packages',
            ]],
            ['type' => 'why_choose_us', 'data' => $this->whyChooseUs($gallery->get(0)?->id)],
            ['type' => 'about_us', 'data' => [
                'eyebrow' => 'About us',
                'heading' => "Welcome to {$agency->name}",
                'image' => $gallery->get(1)?->id ?? $destinations->first()?->cardMedia?->id,
                'image_secondary' => $gallery->get(2)?->id,
                'cta_label' => 'More about us',
                'cta_url' => '/about',
            ]],
            ['type' => 'services', 'data' => $this->services()],
            ['type' => 'statistics', 'data' => [
                'heading' => '',
                'items' => [
                    ['value' => '{destinations}', 'suffix' => '', 'label' => $destinations->count() === 1 ? 'Destination we specialise in' : 'Destinations we specialise in'],
                    ['value' => '{packages}', 'suffix' => '', 'label' => 'Curated travel packages'],
                    ['value' => '{itinerary_days}', 'suffix' => '', 'label' => 'Days of planned itineraries'],
                ],
            ]],
            ['type' => 'image_gallery', 'data' => [
                'eyebrow' => 'Gallery',
                'heading' => "Moments from $where",
                'images' => $gallery->skip(3)->take(8)->values()
                    ->map(fn (MediaAsset $asset) => ['image' => $asset->id, 'caption' => (string) $asset->alt_text])->all(),
                'layout' => 'mosaic',
            ]],
            // Present but empty: appears on the website only once real customer reviews are added.
            ['type' => 'testimonials', 'data' => ['eyebrow' => 'Reviews', 'heading' => 'What our travellers say', 'items' => []]],
            ['type' => 'faqs', 'data' => $this->faqs()],
            ['type' => 'call_to_action', 'data' => $this->callToAction($destinations->last()?->heroMedia?->id)],
        ];
    }

    private function whyChooseUs(?int $imageId): array
    {
        return [
            'eyebrow' => 'Why travel with us',
            'heading' => 'Planning that feels personal',
            'subheading' => 'A simple, transparent way to plan a trip you will actually enjoy.',
            'image' => $imageId,
            'items' => [
                ['icon' => 'compass', 'title' => 'Itineraries shaped around you', 'text' => 'Tell us how you like to travel and we adjust the pace, stays and experiences to match.'],
                ['icon' => 'file-text', 'title' => 'Clear, itemised quotations', 'text' => 'Every quotation lists what is included and what is not, so there are no surprises later.'],
                ['icon' => 'message-circle', 'title' => 'One point of contact', 'text' => 'From your first question to your journey home, you deal with the same team throughout.'],
                ['icon' => 'map-pin', 'title' => 'Focused destination knowledge', 'text' => 'We concentrate on the destinations we sell, so our suggestions are specific and practical.'],
            ],
        ];
    }

    private function services(): array
    {
        return [
            'eyebrow' => 'What we do',
            'heading' => 'Everything for your trip, in one place',
            'subheading' => 'Choose a ready-made package or ask us to combine the pieces you need.',
            'items' => [
                ['icon' => 'luggage', 'title' => 'Holiday packages', 'text' => 'Ready-to-book itineraries with stays, transfers and sightseeing planned day by day.'],
                ['icon' => 'hotel', 'title' => 'Hotels & stays', 'text' => 'Accommodation options matched to your budget, location preferences and travel style.'],
                ['icon' => 'car', 'title' => 'Transfers', 'text' => 'Airport pick-ups and transport between cities arranged as part of your itinerary.'],
                ['icon' => 'camera', 'title' => 'Tours & experiences', 'text' => 'Sightseeing, activities and local experiences added to any package on request.'],
            ],
        ];
    }

    private function faqs(): array
    {
        return [
            'eyebrow' => 'Good to know',
            'heading' => 'Frequently asked questions',
            'subheading' => '',
            'items' => [
                ['question' => 'How do I book a package?', 'answer' => 'Send an inquiry from any package page or from our contact page. We will confirm availability for your dates and reply with a detailed quotation.'],
                ['question' => 'Can a package be customised?', 'answer' => 'Yes. Every package is a starting point — the number of days, hotel category, activities and pace can all be adjusted to suit you.'],
                ['question' => 'Are the prices shown final?', 'answer' => 'Prices shown are starting prices. The final price depends on your travel dates, hotel choices and group size, and is confirmed in your quotation.'],
                ['question' => 'What documents do I need to travel?', 'answer' => 'Passport and visa requirements depend on your nationality and destination. Please check the official requirements for your trip before booking.'],
            ],
        ];
    }

    private function callToAction(?int $imageId): array
    {
        return [
            'eyebrow' => 'Start planning',
            'heading' => 'Ready when you are',
            'subheading' => 'Tell us where you want to go and when. We will take it from there.',
            'image' => $imageId,
            'cta_label' => 'Plan my trip',
            'cta_url' => '/contact',
            'secondary_label' => 'Browse packages',
            'secondary_url' => '/packages',
        ];
    }

    /**
     * Legal pages are never written for the agency. They are created as unpublished drafts
     * containing only a review notice and a checklist of topics to cover.
     *
     * @param  list<string>  $topics
     */
    private function legalPage(string $title, string $slug, array $topics): array
    {
        $list = implode('', array_map(fn (string $topic) => '<li>'.e($topic).'</li>', $topics));

        return [
            'type' => PageType::Legal, 'title' => $title, 'slug' => $slug, 'publish' => false,
            'requires_review' => true, 'show_in_sitemap' => true,
            'sections' => [
                ['type' => 'rich_text', 'data' => [
                    'heading' => $title,
                    'body' => '<p><strong>Draft placeholder — not yet published.</strong> This page has no legal content yet. '
                        .'Replace this text with your own '.e(mb_strtolower($title)).', reviewed by a qualified adviser, before publishing it.</p>'
                        .'<h3>Topics this page usually covers</h3><ul>'.$list.'</ul>',
                    'width' => 'narrow',
                ]],
            ],
        ];
    }
}
