<?php

namespace App\Site;

use App\Models\Agency;
use App\Models\AgencyBranding;
use App\Models\AgencySettings;
use App\Models\MediaAsset;
use App\Models\Theme;
use App\Themes\ThemeTokens;
use Illuminate\Support\Facades\View;

/**
 * Shared with every public template as $site: the agency, its brand, navigation and helpers.
 */
final class SiteContext
{
    /** @param array<string, list<NavLink>> $menus */
    public function __construct(
        public readonly Agency $agency,
        public readonly Theme $theme,
        public readonly ?AgencyBranding $branding,
        public readonly ?AgencySettings $settings,
        public readonly ThemeTokens $tokens,
        public readonly SiteUrl $url,
        public readonly TenantCatalog $catalog,
        public readonly bool $isPreview,
        private readonly array $menus,
    ) {}

    public function name(): string
    {
        return $this->agency->name;
    }

    public function logo(): ?MediaAsset
    {
        return $this->branding?->logo;
    }

    /** Logo for dark surfaces; falls back to the main logo. */
    public function logoLight(): ?MediaAsset
    {
        return $this->branding?->logoLight ?? $this->branding?->logo;
    }

    public function favicon(): ?MediaAsset
    {
        return $this->branding?->favicon;
    }

    /** @return list<NavLink> */
    public function menu(string $location): array
    {
        return $this->menus[$location] ?? [];
    }

    /** Theme / branding switch, e.g. $site->option('globe', true). */
    public function option(string $key, mixed $default = null): mixed
    {
        return $this->branding?->option($key, $default) ?? $default;
    }

    public function headerStyle(): string
    {
        return $this->branding?->header_style ?: 'default';
    }

    public function footerStyle(): string
    {
        return $this->branding?->footer_style ?: 'default';
    }

    /**
     * Typography overrides chosen in the Branding Manager (catalogue keys), if any.
     *
     * @return array{display?: string, body?: string}
     */
    public function fontOverrides(): array
    {
        return array_filter([
            'display' => $this->branding?->fonts['display'] ?? null,
            'body' => $this->branding?->fonts['body'] ?? null,
        ], fn ($key) => \App\Themes\FontCatalog::exists($key));
    }

    /** CSS that swaps the theme's font variables for the agency's chosen typefaces ("" when none). */
    public function fontCss(): string
    {
        $css = '';

        foreach ($this->fontOverrides() as $role => $key) {
            $css .= '--font-'.$role.':'.\App\Themes\FontCatalog::stack($key).';';
        }

        return $css === '' ? '' : ':root{'.$css.'}';
    }

    /** Only the social profiles that were actually provided. @return array<string, string> */
    public function socialLinks(): array
    {
        return array_filter($this->agency->social_links ?? [], fn ($url) => is_string($url) && preg_match('#^https?://#i', $url));
    }

    /** @return list<array{label: string, value: string}> */
    public function businessHours(): array
    {
        return array_values(array_filter(
            $this->agency->business_hours ?? [],
            fn ($row) => is_array($row) && filled($row['label'] ?? null) && filled($row['value'] ?? null),
        ));
    }

    public function whatsappLink(?string $message = null): ?string
    {
        return $this->agency->whatsappLink($message);
    }

    public function showWhatsappButton(): bool
    {
        return ($this->settings?->show_whatsapp_button ?? true) && $this->whatsappLink() !== null;
    }

    public function currency(): string
    {
        return $this->settings?->currency ?? 'USD';
    }

    /**
     * First existing view among the active theme and the shared fallbacks.
     * e.g. view('sections.faqs') → themes.luxe-voyage.sections.faqs or themes._shared.sections.faqs
     */
    public function view(string $name): string
    {
        $themed = 'themes.'.$this->theme->key.'.'.$name;

        return View::exists($themed) ? $themed : 'themes._shared.'.$name;
    }

    public function themeKey(): string
    {
        return $this->theme->key;
    }
}
