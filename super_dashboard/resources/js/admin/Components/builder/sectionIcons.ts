import {
    BadgePercent, Building2, ChartNoAxesColumn, CircleHelp, Clapperboard, ConciergeBell, GalleryHorizontal, Images, LayoutTemplate,
    Mail, MapPinned, Megaphone, MessageCircle, MessageSquareQuote, Package, PanelTop, Search, ShieldCheck, Text, Video,
} from '@lucide/vue';
import type { Component } from 'vue';

/** Lucide components for the icon names used by SectionRegistry (kebab-case). */
const ICONS: Record<string, Component> = {
    'gallery-horizontal': GalleryHorizontal,
    clapperboard: Clapperboard,
    search: Search,
    'map-pinned': MapPinned,
    package: Package,
    'building-2': Building2,
    'concierge-bell': ConciergeBell,
    'shield-check': ShieldCheck,
    'badge-percent': BadgePercent,
    images: Images,
    video: Video,
    'chart-no-axes-column': ChartNoAxesColumn,
    'message-square-quote': MessageSquareQuote,
    'circle-help': CircleHelp,
    megaphone: Megaphone,
    mail: Mail,
    'message-circle': MessageCircle,
    text: Text,
    'panel-top': PanelTop,
};

export function sectionIcon(name: string | undefined): Component {
    return (name && ICONS[name]) || LayoutTemplate;
}

/** Palette grouping: how editors think about sections, not how the schema lists them. */
export const SECTION_GROUPS: Array<{ label: string; types: string[] }> = [
    { label: 'Heroes & banners', types: ['hero_slider', 'hero_video', 'custom_banner', 'call_to_action'] },
    { label: 'Packages & destinations', types: ['travel_packages', 'special_offers', 'featured_destinations', 'destination_search'] },
    { label: 'About the agency', types: ['about_us', 'services', 'why_choose_us', 'statistics', 'testimonials'] },
    { label: 'Media', types: ['image_gallery', 'video_gallery'] },
    { label: 'Content & contact', types: ['rich_text', 'faqs', 'contact_form', 'whatsapp_cta'] },
];
