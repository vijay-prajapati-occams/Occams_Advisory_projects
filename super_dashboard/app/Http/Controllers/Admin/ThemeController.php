<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AgencyStatus;
use App\Models\Agency;
use App\Models\Theme;
use App\Models\ThemePreset;
use App\Themes\ThemeTokens;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

/** Website Theme Library: the four themes, where they are used, and reusable colour presets. */
class ThemeController extends AdminController
{
    public function index(Request $request): Response
    {
        $this->authorizePermission('agencies.view');

        $usage = Agency::query()->selectRaw('theme_id, count(*) as total, count(*) filter (where status = ?) as published', [AgencyStatus::Published->value])
            ->groupBy('theme_id')->get()->keyBy('theme_id');

        return Inertia::render('Themes/Index', [
            'themes' => Theme::query()->with('presets')->orderBy('sort_order')->get()->map(fn (Theme $theme) => [
                'id' => $theme->id,
                'key' => $theme->key,
                'name' => $theme->name,
                'style' => $theme->style,
                'description' => $theme->description,
                'ideal_for' => $theme->ideal_for,
                'fonts' => $theme->fonts,
                'features' => $theme->features,
                'is_active' => $theme->is_active,
                'tokens' => ThemeTokens::resolve($theme->default_tokens)->toArray(),
                'presets' => $theme->presets->map(fn (ThemePreset $preset) => $this->preset($preset, $theme)),
                'preview' => WizardController::themePreviews($theme->key),
                'websites' => (int) ($usage[$theme->id]->total ?? 0),
                'websites_published' => (int) ($usage[$theme->id]->published ?? 0),
                'demo' => Agency::query()->accessibleBy($request->user())->where('theme_id', $theme->id)->where('status', AgencyStatus::Published)
                    ->with('primaryDomain')->orderBy('id')->first()?->url('/'),
            ]),
            'universalPresets' => ThemePreset::query()->whereNull('theme_id')->orderBy('sort_order')->get()->map(fn (ThemePreset $preset) => $this->preset($preset, null)),
            'tokenLabels' => ThemeTokens::LABELS,
            'canManage' => $request->user()->hasPermission('themes.manage'),
        ]);
    }

    /** Take a theme out of (or back into) the choices offered for new websites. Existing sites keep working. */
    public function toggle(Theme $theme): RedirectResponse
    {
        $this->authorizePermission('themes.manage');

        if ($theme->is_active && Theme::query()->where('is_active', true)->count() <= 1) {
            return back()->with('error', 'At least one theme must stay available.');
        }

        $theme->update(['is_active' => ! $theme->is_active]);

        return back()->with('success', $theme->is_active ? "{$theme->name} is available again." : "{$theme->name} is hidden from new websites. Sites already using it are unaffected.");
    }

    public function storePreset(Request $request): RedirectResponse
    {
        $this->authorizePermission('themes.manage');

        $data = $this->validatePreset($request);

        ThemePreset::create([
            'theme_id' => $data['theme_id'] ?? null,
            'name' => $data['name'],
            'tokens' => ThemeTokens::sanitize($data['tokens']),
            'is_system' => false,
            'sort_order' => (int) ThemePreset::query()->where('theme_id', $data['theme_id'] ?? null)->max('sort_order') + 1,
        ]);

        return back()->with('success', 'Palette saved.');
    }

    public function updatePreset(Request $request, ThemePreset $preset): RedirectResponse
    {
        $this->authorizePermission('themes.manage');

        $data = $this->validatePreset($request, $preset);
        $preset->update(['name' => $data['name'], 'tokens' => ThemeTokens::sanitize($data['tokens'])]);

        return back()->with('success', 'Palette updated.');
    }

    public function destroyPreset(ThemePreset $preset): RedirectResponse
    {
        $this->authorizePermission('themes.manage');

        if ($preset->is_system) {
            return back()->with('error', 'Built-in palettes cannot be deleted.');
        }

        // Presets are starting points only: websites store their own copy of the colours, so nothing breaks.
        $preset->delete();

        return back()->with('success', 'Palette deleted.');
    }

    private function validatePreset(Request $request, ?ThemePreset $preset = null): array
    {
        return $request->validate([
            'theme_id' => ['nullable', 'integer', Rule::exists('themes', 'id')],
            'name' => ['required', 'string', 'min:2', 'max:60', Rule::unique('theme_presets', 'name')
                ->where('theme_id', $preset ? $preset->theme_id : $request->input('theme_id'))->ignore($preset?->id)],
            ...ThemeTokens::rules('tokens', required: true),
        ]);
    }

    private function preset(ThemePreset $preset, ?Theme $theme): array
    {
        return [
            'id' => $preset->id,
            'name' => $preset->name,
            'is_system' => $preset->is_system,
            'tokens' => ThemeTokens::resolve($theme?->default_tokens ?? [], $preset->tokens)->toArray(),
        ];
    }
}
