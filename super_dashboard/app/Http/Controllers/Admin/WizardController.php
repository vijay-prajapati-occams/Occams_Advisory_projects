<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Agency\GenerateWebsite;
use App\Actions\Agency\PublishAgency;
use App\Enums\PackageStatus;
use App\Models\Destination;
use App\Models\MediaAsset;
use App\Models\Theme;
use App\Models\ThemePreset;
use App\Models\TravelPackage;
use App\Models\WebsiteDraft;
use App\Sections\SectionRegistry;
use App\Services\Website\SubdomainService;
use App\Site\SiteContextFactory;
use App\Site\SiteRenderer;
use App\Support\Admin\AgencyPresenter;
use App\Support\Money;
use App\Support\Wizard\WizardPayload;
use App\Themes\ThemeTokens;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

/**
 * The one-click website generator.
 *
 * Wizard state is saved server-side in website_drafts on every change (so nothing is lost on reload),
 * the live preview is the real generation pipeline run inside a rolled-back transaction, and the
 * final "Generate" call is idempotent on the draft id.
 */
class WizardController extends AdminController
{
    /** Resume the user's unfinished draft or start a new one. */
    public function create(Request $request): RedirectResponse
    {
        $this->authorizePermission('agencies.create');

        $draft = $request->boolean('new')
            ? null
            : WebsiteDraft::query()->where('user_id', $request->user()->id)->whereNull('agency_id')->latest('updated_at')->first();

        $draft ??= WebsiteDraft::create(['user_id' => $request->user()->id, 'step' => 1, 'payload' => WizardPayload::defaults()]);

        return redirect()->route('admin.wizard.edit', $draft);
    }

    public function edit(Request $request, WebsiteDraft $draft): Response|RedirectResponse
    {
        $this->authorizeDraft($request, $draft);

        if ($draft->agency_id) {
            return redirect()->route('admin.wizard.done', $draft);
        }

        $payload = WizardPayload::clean($draft->payload ?? []);

        $packageCounts = TravelPackage::query()->where('status', PackageStatus::Published)
            ->selectRaw('destination_id, count(*) as aggregate')->groupBy('destination_id')->pluck('aggregate', 'destination_id');

        return Inertia::render('Wizard/Create', [
            'draft' => ['id' => $draft->id, 'step' => $draft->step, 'payload' => $payload],
            'media' => MediaAsset::query()->whereIn('id', array_filter([$payload['logo_media_id'], $payload['logo_light_media_id'], $payload['favicon_media_id']]))
                ->get()->keyBy('id')->map->toSummary(),
            'themes' => Theme::query()->where('is_active', true)->with('presets')->orderBy('sort_order')->get()->map(fn (Theme $theme) => [
                'id' => $theme->id,
                'key' => $theme->key,
                'name' => $theme->name,
                'style' => $theme->style,
                'description' => $theme->description,
                'ideal_for' => $theme->ideal_for,
                'fonts' => $theme->fonts,
                'tokens' => ThemeTokens::resolve($theme->default_tokens)->toArray(),
                'presets' => $theme->presets->map(fn (ThemePreset $preset) => ['id' => $preset->id, 'name' => $preset->name, 'tokens' => ThemeTokens::resolve($theme->default_tokens, $preset->tokens)->toArray()]),
                'preview' => self::themePreviews($theme->key),
            ]),
            'universalPresets' => ThemePreset::query()->whereNull('theme_id')->orderBy('sort_order')->get()
                ->map(fn (ThemePreset $preset) => ['id' => $preset->id, 'name' => $preset->name, 'tokens' => ThemeTokens::resolve([], $preset->tokens)->toArray()]),
            'tokenLabels' => ThemeTokens::LABELS,
            'destinations' => Destination::query()->where('is_active', true)->with(['country:id,name', 'cardMedia', 'heroMedia'])->orderBy('sort_order')->orderBy('name')->get()
                ->map(fn (Destination $destination) => [
                    'id' => $destination->id,
                    'name' => $destination->name,
                    'label' => $destination->displayName(),
                    'country' => $destination->country?->name,
                    'type' => $destination->type->label(),
                    'tagline' => $destination->tagline,
                    'image' => $destination->image()?->thumbUrl(),
                    'packages_count' => (int) ($packageCounts[$destination->id] ?? 0),
                ]),
            'packages' => TravelPackage::query()->where('status', PackageStatus::Published)
                ->with(['coverMedia', 'category:id,name'])->orderByDesc('is_featured')->orderBy('sort_order')->orderBy('id')->get()
                ->map(fn (TravelPackage $package) => [
                    'id' => $package->id,
                    'title' => $package->title,
                    'destination_id' => $package->destination_id,
                    'category' => $package->category?->name,
                    'duration' => $package->durationLabel(),
                    'price' => $package->starting_price !== null ? (float) $package->starting_price : null,
                    'price_formatted' => Money::format($package->starting_price, $package->currency),
                    'currency' => $package->currency,
                    'is_featured' => $package->is_featured,
                    'image' => $package->coverMedia?->thumbUrl(),
                ]),
            'collections' => SectionRegistry::PACKAGE_COLLECTIONS,
            'baseDomain' => config('tenancy.base_domain'),
            'previewUrl' => route('admin.wizard.preview', ['draft' => $draft->id]),
        ]);
    }

    /** Autosave. Lenient on purpose: a half-finished form must always be saveable. */
    public function update(Request $request, WebsiteDraft $draft): JsonResponse
    {
        $this->authorizeDraft($request, $draft);
        abort_if($draft->agency_id !== null, 409, 'This website has already been generated.');

        $data = $request->validate(WizardPayload::draftRules());

        $draft->update([
            'payload' => WizardPayload::clean($data['payload']),
            'step' => $data['step'] ?? $draft->step,
        ]);

        return response()->json(['saved_at' => now()->toIso8601String()]);
    }

    /** Is this web address free? Returns the address that would actually be reserved. */
    public function checkSlug(Request $request, SubdomainService $subdomains): JsonResponse
    {
        $this->authorizePermission('agencies.create');

        $desired = $subdomains->normalize((string) $request->query('value', ''));
        $final = $subdomains->unique($desired);

        return response()->json([
            'slug' => $final,
            'host' => $subdomains->hostFor($final),
            'available' => $final === $desired,
            'reserved' => $subdomains->isReserved($desired),
        ]);
    }

    /**
     * Live preview of the website exactly as it would be generated.
     *
     * The real generator runs inside a database transaction, the requested page is rendered
     * from the result, and the transaction is rolled back – so the preview can never drift from
     * what "Generate" produces, and nothing is persisted.
     */
    public function preview(Request $request, WebsiteDraft $draft, GenerateWebsite $generate, SiteContextFactory $sites, ?string $path = null): SymfonyResponse
    {
        $this->authorizeDraft($request, $draft);

        if ($request->isMethod('POST')) {
            return response()->json(['message' => 'Preview mode: submissions are only saved on the live website.', 'preview' => true]);
        }

        DB::beginTransaction();

        try {
            $agency = $generate->build(WizardPayload::previewBlueprint($draft));

            $sites->boot($agency, preview: true, base: route('admin.wizard.preview', ['draft' => $draft->id], false), request: $request);

            $response = app(SiteRenderer::class)->dispatch($request, (string) $path);
        } finally {
            DB::rollBack();
        }

        $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        $response->headers->set('Cache-Control', 'no-store, private');

        return $response;
    }

    /** GENERATE MY WEBSITE. */
    public function generate(Request $request, WebsiteDraft $draft, GenerateWebsite $generate): RedirectResponse
    {
        $this->authorizeDraft($request, $draft);

        if ($draft->agency_id) {
            return redirect()->route('admin.wizard.done', $draft); // already generated: idempotent
        }

        $payload = WizardPayload::clean($draft->payload ?? []);

        // Empty strings are "not provided", not invalid.
        $input = array_map(fn ($value) => $value === '' ? null : $value, $payload);
        $input['social_links'] = array_filter($payload['social_links'], 'filled');
        $input['business_hours'] = array_values(array_filter($payload['business_hours'], fn ($row) => filled($row['label'] ?? null) || filled($row['value'] ?? null)));

        $validated = Validator::make($input, WizardPayload::finalRules(), WizardPayload::finalMessages())->validate();

        // Publishing needs its own permission; without it the website is created as a draft.
        $validated['publish'] = ($validated['publish'] ?? false) && $request->user()->hasPermission('agencies.publish');

        $agency = $generate->handle(WizardPayload::finalBlueprint($draft, $validated));

        $draft->forceFill(['agency_id' => $agency->id, 'step' => 7])->save();

        // Restricted admins automatically get access to the website they created.
        if (! $request->user()->isSuperAdmin()) {
            $request->user()->agencies()->syncWithoutDetaching([$agency->id]);
            $request->user()->flushAccessCache();
        }

        return redirect()->route('admin.wizard.done', $draft);
    }

    public function done(Request $request, WebsiteDraft $draft, PublishAgency $publish): Response|RedirectResponse
    {
        $this->authorizeDraft($request, $draft);

        $agency = $draft->agency;

        if ($agency === null) {
            return redirect()->route('admin.wizard.edit', $draft);
        }

        $agency->load(['destinations:id,name', 'domains']);

        return Inertia::render('Wizard/Done', [
            'agency' => AgencyPresenter::summary($agency),
            'destinations' => $agency->destinations->pluck('name'),
            'counts' => [
                'packages' => $agency->agencyPackages()->count(),
                'pages' => $agency->pages()->count(),
                'pages_published' => $agency->pages()->where('status', 'published')->count(),
            ],
            // The site is only reported as live when its routing + publication checks pass.
            'isLive' => $agency->isPublished() && $publish->problems($agency) === [],
            'publishProblems' => $agency->isPublished() ? [] : $publish->problems($agency),
            'sharePreviewUrl' => $agency->previewUrl(),
        ]);
    }

    public function destroy(Request $request, WebsiteDraft $draft): RedirectResponse
    {
        $this->authorizeDraft($request, $draft);

        if ($draft->agency_id === null) {
            // Remove logo uploads that were never attached to a website.
            $payload = $draft->payload ?? [];
            MediaAsset::query()->whereNull('agency_id')->where('folder', 'wizard-uploads')->where('uploaded_by', $draft->user_id)
                ->whereIn('id', array_filter([$payload['logo_media_id'] ?? null, $payload['logo_light_media_id'] ?? null, $payload['favicon_media_id'] ?? null]))
                ->get()->each(fn (MediaAsset $asset) => app(\App\Services\Media\MediaLibrary::class)->delete($asset));

            $draft->delete();
        }

        return redirect()->route('admin.agencies.index')->with('info', 'Draft discarded.');
    }

    /** Wizard drafts are private to the admin who started them. */
    private function authorizeDraft(Request $request, WebsiteDraft $draft): void
    {
        $this->authorizePermission('agencies.create');
        abort_unless($draft->user_id === $request->user()->id, 404);
    }

    /** @return array{desktop: ?string, mobile: ?string} */
    public static function themePreviews(string $key): array
    {
        $file = fn (string $name) => is_file(public_path("themes/$key/$name.jpg")) ? asset("themes/$key/$name.jpg").'?v='.filemtime(public_path("themes/$key/$name.jpg")) : null;

        return ['desktop' => $file('desktop'), 'mobile' => $file('mobile')];
    }
}
