<?php

namespace App\Sections;

use App\Enums\SectionType;

/**
 * Declares every page-builder section: its editable fields, defaults and validation.
 *
 * The same definitions drive (1) the dashboard's schema-generated edit forms,
 * (2) server-side validation + sanitising of section data, and (3) rendering.
 * CMS users can only ever fill these typed fields – never raw HTML or JavaScript.
 */
final class SectionRegistry
{
    /** Icons selectable for service / feature items (keys of resources/data/icons.json). */
    public const array ICONS = [
        'compass', 'map', 'map-pin', 'route', 'plane', 'hotel', 'bed', 'car', 'bus', 'ship', 'sailboat', 'luggage',
        'ticket', 'calendar-days', 'clock', 'wallet', 'credit-card', 'banknote', 'shield-check', 'badge-check',
        'headset', 'message-circle', 'phone', 'users', 'heart', 'star', 'sparkles', 'gem', 'award', 'thumbs-up',
        'camera', 'binoculars', 'mountain', 'tent', 'backpack', 'footprints', 'tree-palm', 'waves', 'umbrella',
        'sun', 'leaf', 'utensils', 'wine', 'coffee', 'landmark', 'globe', 'languages', 'file-text', 'briefcase',
        'handshake', 'life-buoy', 'baby',
    ];

    public const array PACKAGE_COLLECTIONS = [
        'popular' => 'Popular packages',
        'offers' => 'Special offers',
        'new' => 'New arrivals',
        'honeymoon' => 'Honeymoon picks',
        'family' => 'Family favourites',
    ];

    /** @var array<string, SectionDefinition>|null */
    private ?array $definitions = null;

    public function get(SectionType|string $type): SectionDefinition
    {
        $key = $type instanceof SectionType ? $type->value : $type;

        return $this->all()[$key] ?? throw new \InvalidArgumentException("Unknown section type [$key].");
    }

    /** @return array<string, SectionDefinition> */
    public function all(): array
    {
        return $this->definitions ??= $this->build();
    }

    /** Definitions serialised for the page-builder UI. */
    public function toFrontend(): array
    {
        return array_values(array_map(fn (SectionDefinition $d) => $d->toArray(), $this->all()));
    }

    /** @return array<string, SectionDefinition> */
    private function build(): array
    {
        $eyebrow = Field::text('eyebrow', 'Eyebrow', max: 60, help: 'Small label shown above the heading.');
        $heading = fn (string $default = '') => Field::text('heading', 'Heading', max: 160, default: $default);
        $sub = fn (string $default = '') => Field::textarea('subheading', 'Supporting text', max: 400, default: $default);
        $cta = [
            Field::text('cta_label', 'Button label', max: 40),
            Field::link('cta_url', 'Button link'),
        ];
        $icon = Field::select('icon', 'Icon', array_combine(self::ICONS, self::ICONS), default: 'compass');

        $definitions = [
            new SectionDefinition(SectionType::HeroSlider, 'Full-width cinematic hero with one or more slides.', 'gallery-horizontal', [
                Field::repeater('slides', 'Slides', [
                    Field::image('image', 'Background image'),
                    Field::text('eyebrow', 'Eyebrow', max: 60),
                    Field::text('heading', 'Heading', max: 120),
                    Field::textarea('subheading', 'Supporting text', max: 300),
                    Field::text('cta_label', 'Button label', max: 40),
                    Field::link('cta_url', 'Button link'),
                ], min: 1, max: 6, itemLabel: 'heading'),
                Field::toggle('autoplay', 'Auto-advance slides', default: true),
                Field::number('interval', 'Seconds per slide', min: 3, max: 15, default: 6),
                Field::select('overlay', 'Image overlay', ['light' => 'Light', 'medium' => 'Medium', 'strong' => 'Strong'], default: 'medium'),
            ]),

            new SectionDefinition(SectionType::HeroVideo, 'Hero with a muted background video and poster fallback.', 'clapperboard', [
                Field::videoFile('video_url', 'Video file URL', help: 'Direct link to an MP4/WebM file on your media storage or CDN.'),
                Field::image('poster', 'Poster image', help: 'Shown before the video loads and when motion is reduced.'),
                $eyebrow,
                $heading(),
                $sub(),
                ...$cta,
                Field::select('overlay', 'Video overlay', ['light' => 'Light', 'medium' => 'Medium', 'strong' => 'Strong'], default: 'medium'),
            ]),

            new SectionDefinition(SectionType::DestinationSearch, 'Search bar that filters the packages page.', 'search', [
                $heading('Find your next journey'),
                $sub(),
                Field::toggle('show_duration', 'Show duration filter', default: true),
                Field::toggle('show_budget', 'Show budget filter', default: true),
            ]),

            new SectionDefinition(SectionType::FeaturedDestinations, 'Grid of the destinations this agency sells.', 'map-pinned', [
                $eyebrow,
                $heading('Featured destinations'),
                $sub(),
                Field::select('source', 'Destinations to show', ['auto' => 'All assigned destinations', 'manual' => 'Hand-picked'], default: 'auto'),
                Field::destinations('destination_ids', 'Hand-picked destinations', showWhen: ['source' => 'manual']),
                Field::number('limit', 'Maximum to show', min: 1, max: 12, default: 6),
            ]),

            new SectionDefinition(SectionType::TravelPackages, 'A collection of package cards.', 'package', [
                $eyebrow,
                $heading('Popular packages'),
                $sub(),
                Field::select('source', 'Packages to show', [
                    'featured' => 'Featured packages',
                    'collection' => 'A homepage collection',
                    'destination' => 'One destination',
                    'manual' => 'Hand-picked',
                    'all' => 'Latest packages',
                ], default: 'featured'),
                Field::select('collection', 'Collection', self::PACKAGE_COLLECTIONS, default: 'popular', showWhen: ['source' => 'collection']),
                Field::destination('destination_id', 'Destination', showWhen: ['source' => 'destination']),
                Field::packages('package_ids', 'Hand-picked packages', showWhen: ['source' => 'manual']),
                Field::number('limit', 'Maximum to show', min: 1, max: 12, default: 6),
                Field::select('layout', 'Layout', ['grid' => 'Grid', 'carousel' => 'Carousel'], default: 'grid'),
                Field::text('cta_label', 'Button label', max: 40, default: 'View all packages'),
                Field::link('cta_url', 'Button link', default: '/packages'),
            ]),

            new SectionDefinition(SectionType::AboutUs, 'Company introduction with imagery.', 'building-2', [
                $eyebrow,
                $heading('About us'),
                Field::richText('body', 'Story', help: 'Leave empty to use the agency\'s About text.'),
                Field::image('image', 'Main image'),
                Field::image('image_secondary', 'Secondary image'),
                Field::repeater('points', 'Key points', [Field::text('text', 'Point', max: 140)], max: 6, itemLabel: 'text'),
                ...$cta,
            ]),

            new SectionDefinition(SectionType::Services, 'What the agency offers.', 'concierge-bell', [
                $eyebrow,
                $heading('Our services'),
                $sub(),
                Field::repeater('items', 'Services', [
                    $icon,
                    Field::text('title', 'Title', max: 80),
                    Field::textarea('text', 'Description', max: 300),
                ], max: 8, itemLabel: 'title'),
            ]),

            new SectionDefinition(SectionType::WhyChooseUs, 'Reasons to book with the agency.', 'shield-check', [
                $eyebrow,
                $heading('Why choose us'),
                $sub(),
                Field::image('image', 'Image'),
                Field::repeater('items', 'Reasons', [
                    $icon,
                    Field::text('title', 'Title', max: 80),
                    Field::textarea('text', 'Description', max: 300),
                ], max: 6, itemLabel: 'title'),
            ]),

            new SectionDefinition(SectionType::SpecialOffers, 'Packages carrying a promotional label or in the Offers collection.', 'badge-percent', [
                $eyebrow,
                $heading('Special offers'),
                $sub(),
                Field::number('limit', 'Maximum to show', min: 1, max: 8, default: 3),
                Field::text('note', 'Small print', max: 200, help: 'E.g. validity or conditions of the offers.'),
            ]),

            new SectionDefinition(SectionType::ImageGallery, 'Photo gallery with a lightbox.', 'images', [
                $eyebrow,
                $heading('Gallery'),
                $sub(),
                Field::repeater('images', 'Images', [
                    Field::image('image', 'Image'),
                    Field::text('caption', 'Caption', max: 140),
                ], max: 24, itemLabel: 'caption'),
                Field::select('layout', 'Layout', ['mosaic' => 'Mosaic', 'grid' => 'Even grid', 'carousel' => 'Carousel'], default: 'mosaic'),
            ]),

            new SectionDefinition(SectionType::VideoGallery, 'Videos from YouTube or Vimeo.', 'video', [
                $eyebrow,
                $heading('Travel films'),
                $sub(),
                Field::repeater('videos', 'Videos', [
                    Field::text('title', 'Title', max: 120),
                    Field::videoEmbed('url', 'YouTube or Vimeo link'),
                    Field::image('poster', 'Cover image'),
                ], max: 9, itemLabel: 'title'),
            ]),

            new SectionDefinition(SectionType::Statistics, 'Animated figures. Use {packages} or {destinations} for live counts.', 'chart-no-axes-column', [
                $heading(),
                Field::repeater('items', 'Figures', [
                    Field::text('value', 'Value', max: 20, help: 'A number, or {packages} / {destinations} / {itinerary_days}.'),
                    Field::text('suffix', 'Suffix', max: 10),
                    Field::text('label', 'Label', max: 60),
                ], max: 6, itemLabel: 'label'),
            ]),

            new SectionDefinition(SectionType::Testimonials, 'Customer reviews. Hidden on the website until you add real ones.', 'message-square-quote', [
                $eyebrow,
                $heading('What our travellers say'),
                Field::repeater('items', 'Testimonials', [
                    Field::textarea('quote', 'Quote', max: 600),
                    Field::text('name', 'Customer name', max: 80),
                    Field::text('detail', 'Trip or location', max: 100),
                    Field::image('avatar', 'Photo'),
                    Field::number('rating', 'Rating (1–5)', min: 1, max: 5),
                ], max: 12, itemLabel: 'name'),
            ]),

            new SectionDefinition(SectionType::Faqs, 'Expandable questions and answers.', 'circle-help', [
                $eyebrow,
                $heading('Frequently asked questions'),
                $sub(),
                Field::repeater('items', 'Questions', [
                    Field::text('question', 'Question', max: 200),
                    Field::textarea('answer', 'Answer', max: 1200),
                ], max: 20, itemLabel: 'question'),
            ]),

            new SectionDefinition(SectionType::CallToAction, 'Bold conversion banner.', 'megaphone', [
                $eyebrow,
                $heading('Ready to start planning?'),
                $sub(),
                Field::image('image', 'Background image'),
                Field::text('cta_label', 'Primary button label', max: 40, default: 'Plan my trip'),
                Field::link('cta_url', 'Primary button link', default: '/contact'),
                Field::text('secondary_label', 'Secondary button label', max: 40),
                Field::link('secondary_url', 'Secondary button link'),
            ]),

            new SectionDefinition(SectionType::ContactForm, 'The inquiry form with optional contact details.', 'mail', [
                $eyebrow,
                $heading('Tell us about your trip'),
                $sub(),
                Field::toggle('show_contact_details', 'Show contact details beside the form', default: true),
            ]),

            new SectionDefinition(SectionType::WhatsappCta, 'Prominent WhatsApp chat prompt. Hidden when no WhatsApp number is set.', 'message-circle', [
                $heading('Prefer to chat?'),
                $sub(),
                Field::text('button_label', 'Button label', max: 40, default: 'Chat on WhatsApp'),
                Field::text('message', 'Pre-filled message', max: 200, default: 'Hello! I would like to know more about your travel packages.'),
            ]),

            new SectionDefinition(SectionType::RichText, 'Formatted text block.', 'text', [
                $heading(),
                Field::richText('body', 'Content'),
                Field::select('width', 'Width', ['narrow' => 'Narrow (reading width)', 'wide' => 'Wide'], default: 'narrow'),
            ]),

            new SectionDefinition(SectionType::CustomBanner, 'Image banner with optional text and button.', 'panel-top', [
                Field::image('image', 'Banner image'),
                $eyebrow,
                $heading(),
                $sub(),
                ...$cta,
                Field::select('height', 'Height', ['short' => 'Short', 'medium' => 'Medium', 'tall' => 'Tall'], default: 'medium'),
                Field::select('align', 'Text alignment', ['left' => 'Left', 'center' => 'Centre'], default: 'left'),
            ]),
        ];

        $map = [];
        foreach ($definitions as $definition) {
            $map[$definition->type->value] = $definition;
        }

        return $map;
    }
}
