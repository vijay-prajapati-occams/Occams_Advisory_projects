import type { MediaSummary, ThemeTokens } from '@/types';

export interface WizardPackageRow {
    id: number;
    featured: boolean;
    price: number | null;
    collections: string[];
}

export interface WizardPayload {
    name: string;
    slug: string;
    tagline: string;
    short_description: string;
    about: string;
    email: string;
    phone: string;
    whatsapp: string;
    address: string;
    city: string;
    state: string;
    country: string;
    social_links: Record<string, string>;
    business_hours: Array<{ label: string; value: string }>;
    logo_media_id: number | null;
    logo_light_media_id: number | null;
    favicon_media_id: number | null;
    destination_ids: number[];
    theme_id: number | null;
    tokens: ThemeTokens;
    /** null = let the platform assign the suggested packages automatically. */
    packages: WizardPackageRow[] | null;
    publish: boolean;
    is_demo: boolean;
}

export interface WizardPreset {
    id: number;
    name: string;
    tokens: ThemeTokens;
}

export interface WizardTheme {
    id: number;
    key: string;
    name: string;
    style: string;
    description: string;
    ideal_for: string | null;
    fonts: { display: string; body: string };
    tokens: ThemeTokens;
    presets: WizardPreset[];
    preview: { desktop: string | null; mobile: string | null };
}

export interface WizardDestination {
    id: number;
    name: string;
    label: string;
    country: string | null;
    type: string;
    tagline: string | null;
    image: string | null;
    packages_count: number;
}

export interface WizardPackage {
    id: number;
    title: string;
    destination_id: number;
    category: string | null;
    duration: string;
    price: number | null;
    price_formatted: string;
    currency: string;
    is_featured: boolean;
    image: string | null;
}

export interface WizardProps {
    draft: { id: string; step: number; payload: WizardPayload };
    media: Record<number, MediaSummary>;
    themes: WizardTheme[];
    universalPresets: WizardPreset[];
    tokenLabels: Record<keyof ThemeTokens, string>;
    destinations: WizardDestination[];
    packages: WizardPackage[];
    collections: Record<string, string>;
    baseDomain: string;
    previewUrl: string;
}
