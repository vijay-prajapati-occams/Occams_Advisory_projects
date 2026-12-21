<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum SectionType: string
{
    use HasOptions;

    case HeroSlider = 'hero_slider';
    case HeroVideo = 'hero_video';
    case DestinationSearch = 'destination_search';
    case FeaturedDestinations = 'featured_destinations';
    case TravelPackages = 'travel_packages';
    case AboutUs = 'about_us';
    case Services = 'services';
    case WhyChooseUs = 'why_choose_us';
    case SpecialOffers = 'special_offers';
    case ImageGallery = 'image_gallery';
    case VideoGallery = 'video_gallery';
    case Statistics = 'statistics';
    case Testimonials = 'testimonials';
    case Faqs = 'faqs';
    case CallToAction = 'call_to_action';
    case ContactForm = 'contact_form';
    case WhatsappCta = 'whatsapp_cta';
    case RichText = 'rich_text';
    case CustomBanner = 'custom_banner';

    public function label(): string
    {
        return match ($this) {
            self::HeroSlider => 'Hero slider',
            self::HeroVideo => 'Hero video',
            self::DestinationSearch => 'Destination search',
            self::FeaturedDestinations => 'Featured destinations',
            self::TravelPackages => 'Travel packages',
            self::AboutUs => 'About us',
            self::Services => 'Our services',
            self::WhyChooseUs => 'Why choose us',
            self::SpecialOffers => 'Special offers',
            self::ImageGallery => 'Image gallery',
            self::VideoGallery => 'Video gallery',
            self::Statistics => 'Statistics',
            self::Testimonials => 'Testimonials',
            self::Faqs => 'FAQs',
            self::CallToAction => 'Call to action',
            self::ContactForm => 'Contact form',
            self::WhatsappCta => 'WhatsApp CTA',
            self::RichText => 'Rich text content',
            self::CustomBanner => 'Custom banner',
        };
    }
}
