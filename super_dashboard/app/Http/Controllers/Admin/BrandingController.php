<?php

namespace App\Http\Controllers\Admin;

use App\Models\Agency;
use App\Models\MediaAsset;
use App\Models\Theme;
use App\Models\ThemePreset;
use App\Services\AuditLogger;
use App\Support\Admin\AgencyPresenter;
use App\Themes\FontCatalog;
use App\Themes\ThemeTokens;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Branding Manager: logo, favicon, colours, fonts, header / footer style and theme switching
 * for ONE agency. Nothing here can affect another agency's website.
 */
class BrandingController extends AdminController
{
    public const array HEADER_STYLES = ['default' => 'Standard', 'compact' => 'Compact'];

    public const array FOOTER_STYLES = ['default' => 'Full footer', 'minimal' => 'Minimal'];

    public function edit(Agency $agency): Response
    {
        $this->authorizeAgency($agency, 'content.manage');

        $agency->load(['branding.logo', 'branding.logoLight', 'branding.favicon', 'theme']);
        $branding = $agency->branding;

        return Inertia::render('Branding/Edit', [
            'agency' => AgencyPresenter::summary($agency),
            'branding' => [
                'theme_id' => $agency->theme_id,
                'tokens' => $agency->tokens()->toArray(),
                'logo_media_id' => $branding?->logo_media_id,
                'logo_light_media_id' => $branding?->logo_light_media_id,
                'favicon_media_id' => $branding?->favicon_media_id,
                'header_style' => $branding?->header_style ?: 'default',
                'footer_style' => $branding?->footer_style ?: 'default',
                'font_display' => FontCatalog::exists($branding?->fonts['display'] ?? null) ? $branding->fonts['display'] : null,
                'font_body' => FontCatalog::exists($branding?->fonts['body'] ?? null) ? $branding->fonts['body'] : null,
                'show_globe' => (bool) ($branding?->option('globe', true)),
            ],
            'media' => [
                'logo' => $branding?->logo?->toSummary(),
                'logo_light' => $branding?->logoLight?->toSummary(),
                'favicon' => $branding?->favicon?->toSummary(),
            ],
            'themes' => Theme::query()->where('is_active', true)->orWhere('id', $agency->theme_id)->with('presets')->orderBy('sort_order')->get()
                ->map(fn (Theme $theme) => [
                    'id' => $theme->id,
                    'key' => $theme->key,
                    'name' => $theme->name,
                    'style' => $theme->style,
                    'description' => $theme->description,
                    'ideal_for' => $theme->ideal_for,
                    'fonts' => $theme->fonts,
                    'features' => $theme->features,
                    'tokens' => ThemeTokens::resolve($theme->default_tokens)->toArray(),
                    'presets' => $theme->presets->map(fn (ThemePreset $preset) => ['id' => $preset->id, 'name' => $preset->name, 'tokens' => ThemeTokens::resolve($theme->default_tokens, $preset->tokens)->toArray()]),
                    'preview' => WizardController::themePreviews($theme->key),
                ]),
            'universalPresets' => ThemePreset::query()->whereNull('theme_id')->orderBy('sort_order')->get()
                ->map(fn (ThemePreset $preset) => ['id' => $preset->id, 'name' => $preset->name, 'tokens' => ThemeTokens::resolve([], $preset->tokens)->toArray()]),
            'tokenLabels' => ThemeTokens::LABELS,
            'fonts' => FontCatalog::options(),
            'headerStyles' => self::HEADER_STYLES,
            'footerStyles' => self::FOOTER_STYLES,
        ]);
    }

    public function update(Request $request, Agency $agency, AuditLogger $audit): RedirectResponse
    {
        $this->authorizeAgency($agency, 'content.manage');

        $usable = fn () => Rule::exists('media_assets', 'id')->whereNull('deleted_at')
            ->where(fn ($q) => $q->whereNull('agency_id')->orWhere('agency_id', $agency->id));   // shared, or this agency's own file

        $data = $request->validate([
            ...ThemeTokens::rules('tokens', required: true),
            'logo_media_id' => ['nullable', 'integer', $usable()],
            'logo_light_media_id' => ['nullable', 'integer', $usable()],
            'favicon_media_id' => ['nullable', 'integer', $usable()],
            'header_style' => ['required', Rule::in(array_keys(self::HEADER_STYLES))],
            'footer_style' => ['required', Rule::in(array_keys(self::FOOTER_STYLES))],
            'font_display' => ['nullable', Rule::in(array_keys(FontCatalog::FONTS))],
            'font_body' => ['nullable', Rule::in(array_keys(FontCatalog::FONTS))],
            'show_globe' => ['boolean'],
        ]);

        $branding = $agency->branding()->firstOrNew();
        $before = $branding->tokens;

        $branding->fill([
            'tokens' => ThemeTokens::sanitize($data['tokens']),
            'logo_media_id' => $data['logo_media_id'] ?? null,
            'logo_light_media_id' => $data['logo_light_media_id'] ?? null,
            'favicon_media_id' => $data['favicon_media_id'] ?? null,
            'header_style' => $data['header_style'],
            'footer_style' => $data['footer_style'],
            'fonts' => array_filter(['display' => $data['font_display'] ?? null, 'body' => $data['font_body'] ?? null]) ?: null,
            'theme_options' => [...($branding->theme_options ?? []), 'globe' => (bool) ($data['show_globe'] ?? true)],
        ]);
        $branding->agency_id = $agency->id;
        $branding->save();

        // Files uploaded for this agency through the picker stay filed under "branding".
        MediaAsset::query()->where('agency_id', $agency->id)
            ->whereIn('id', array_filter([$branding->logo_media_id, $branding->logo_light_media_id, $branding->favicon_media_id]))
            ->where('folder', 'general')->update(['folder' => 'branding']);

        $agency->touchContent();
        $audit->record('agency.branding_updated', "Branding updated for \"{$agency->name}\"", $agency, $agency, $before !== $branding->tokens ? ['tokens' => ['from' => json_encode($before), 'to' => json_encode($branding->tokens)]] : null);

        return back()->with('success', 'Branding saved. The website is using the new look now.');
    }

    /**
     * Theme switching. Only the theme pointer (and optionally the palette) changes:
     * pages, sections, packages, leads and every other record stay exactly as they are.
     */
    public function switchTheme(Request $request, Agency $agency, AuditLogger $audit): RedirectResponse
    {
        $this->authorizeAgency($agency, 'content.manage');

        $data = $request->validate([
            'theme_id' => ['required', 'integer', Rule::exists('themes', 'id')->where('is_active', true)],
            'palette' => ['required', Rule::in(['keep', 'theme'])],
        ]);

        $from = $agency->theme;
        $to = Theme::findOrFail($data['theme_id']);

        if ($from?->id === $to->id) {
            return back()->with('info', "{$agency->name} already uses {$to->name}.");
        }

        $audit->withoutLogging(function () use ($agency, $to, $data): void {
            $agency->forceFill(['theme_id' => $to->id])->save();

            if ($data['palette'] === 'theme') {
                $agency->branding()->update(['tokens' => json_encode(ThemeTokens::sanitize($to->default_tokens))]);
            }
        });

        $agency->touchContent();
        $audit->record('agency.theme_switched', "Theme of \"{$agency->name}\" switched from {$from?->name} to {$to->name}", $agency, $agency, ['theme' => ['from' => $from?->key, 'to' => $to->key]]);

        return back()->with('success', "Theme switched to {$to->name}. All content, packages and leads were kept.");
    }
}
