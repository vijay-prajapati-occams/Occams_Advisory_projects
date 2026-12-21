/**
 * Client-side mirror of App\Site\SeoBuilder, so the SEO Manager can show – while typing – exactly
 * what the public site will output for a page's <title>, meta description and robots tag.
 * Keep in sync with SeoBuilder::forPage / withSuffix / clip / robots.
 */
export interface SeoSettings {
    seo_title: string | null;
    use_title_suffix: boolean;
    seo_title_suffix: string | null;
    seo_description: string | null;
    og_media_id: number | null;
    robots: string;
    package_indexing: 'all' | 'customised_only' | 'none';
    robots_txt_extra: string | null;
}

export interface SeoSite {
    name: string;
    tagline: string | null;
    short_description: string | null;
    host: string | null;
    is_demo: boolean;
    is_published: boolean;
    indexable: boolean;
    sitemap_url: string | null;
    robots_url: string | null;
}

export interface SeoPage {
    id: number;
    title: string;
    path: string;
    type: string;
    is_home: boolean;
    status: string;
    show_in_sitemap: boolean;
    seo_title: string | null;
    seo_description: string | null;
    seo_robots: string | null;
}

type PageSeo = Pick<SeoPage, 'title' | 'is_home' | 'type' | 'seo_title' | 'seo_description' | 'seo_robots'>;

const blank = (value: string | null | undefined): boolean => !value || value.trim() === '';

/** The suffix appended to titles: the custom one, the agency name by default, or none when switched off. */
export function titleSuffix(settings: SeoSettings, site: SeoSite): string {
    if (!settings.use_title_suffix) return '';
    return blank(settings.seo_title_suffix) ? site.name : (settings.seo_title_suffix as string).trim();
}

export function homeTitleFallback(site: SeoSite): string {
    return blank(site.tagline) ? site.name : `${site.name} — ${site.tagline}`;
}

export function pageTitle(page: PageSeo, settings: SeoSettings, site: SeoSite): string {
    const own = blank(page.seo_title) ? null : (page.seo_title as string).trim();
    const siteTitle = blank(settings.seo_title) ? null : (settings.seo_title as string).trim();
    const title = own ?? (page.is_home ? (siteTitle ?? homeTitleFallback(site)) : page.title);

    // The built-in homepage fallback already contains the agency name.
    const skipSuffix = page.is_home && !own && !siteTitle;
    const suffix = titleSuffix(settings, site);

    return skipSuffix || !suffix || title.includes(suffix) ? title : `${title} | ${suffix}`;
}

/** Tags stripped, whitespace collapsed, cut at 160 characters like the meta description. */
export function clip(text: string | null | undefined, limit = 160): string {
    const plain = (text ?? '').replace(/<[^>]*>/g, '').replace(/\s+/g, ' ').trim();
    return plain.length > limit ? `${plain.slice(0, limit).trimEnd()}…` : plain;
}

export function pageDescription(page: PageSeo, settings: SeoSettings, site: SeoSite): string {
    return clip([page.seo_description, settings.seo_description, site.short_description].find((value) => !blank(value)) ?? '');
}

/** Demo and unpublished websites are always noindex, whatever is configured. */
export function pageRobots(page: PageSeo, settings: SeoSettings, site: SeoSite): string {
    if (!site.indexable) return 'noindex,nofollow';
    return page.seo_robots || (page.type === 'thank_you' ? 'noindex,follow' : null) || settings.robots || 'index,follow';
}

export const isIndexed = (robots: string): boolean => !robots.includes('noindex');
