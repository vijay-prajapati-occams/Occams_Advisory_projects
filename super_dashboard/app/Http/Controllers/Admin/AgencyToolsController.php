<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Agency\CloneAgency;
use App\Http\Requests\Admin\Agency\UpdateAgencyRequest;
use App\Jobs\ImportAgencies;
use App\Models\Agency;
use App\Models\AgencyImport;
use App\Models\Destination;
use App\Services\AuditLogger;
use App\Services\Import\AgencyCsvParser;
use App\Support\Admin\AgencyPresenter;
use App\Themes\ThemeTokens;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Productivity tools for creating many websites: clone an existing one, or import a CSV. */
class AgencyToolsController extends AdminController
{
    // --- Clone ---------------------------------------------------------------------------------

    public function cloneForm(Agency $agency): Response
    {
        $this->authorizePermission('agencies.create');
        $this->authorizeAgency($agency, 'agencies.view');

        $agency->load(['destinations:id,name', 'theme:id,name']);

        return Inertia::render('Agencies/Clone', [
            'source' => AgencyPresenter::summary($agency),
            'sourceStats' => [
                'packages' => $agency->agencyPackages()->count(),
                'pages' => $agency->pages()->count(),
                'destination_ids' => $agency->destinations->pluck('id'),
            ],
            'destinations' => Destination::query()->where('is_active', true)->with('country:id,name')->orderBy('sort_order')->get()
                ->map(fn (Destination $d) => ['value' => $d->id, 'label' => $d->displayName()]),
            'tokenLabels' => ThemeTokens::LABELS,
            'baseDomain' => config('tenancy.base_domain'),
        ]);
    }

    public function clone(Request $request, Agency $agency, CloneAgency $clone): RedirectResponse
    {
        $this->authorizePermission('agencies.create');
        $this->authorizeAgency($agency, 'agencies.view');

        $data = $request->validate([
            ...UpdateAgencyRequest::profileRules(),
            'slug' => ['nullable', 'string', 'max:40', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
            'logo_media_id' => ['nullable', 'integer', Rule::exists('media_assets', 'id')->whereNull('agency_id')->whereNull('deleted_at')],
            'logo_light_media_id' => ['nullable', 'integer', Rule::exists('media_assets', 'id')->whereNull('agency_id')->whereNull('deleted_at')],
            'favicon_media_id' => ['nullable', 'integer', Rule::exists('media_assets', 'id')->whereNull('agency_id')->whereNull('deleted_at')],
            'change_colors' => ['boolean'],
            ...ThemeTokens::rules('tokens'),
            'destination_ids' => ['required', 'array', 'min:1', 'max:30'],
            'destination_ids.*' => ['integer', 'distinct', Rule::exists('destinations', 'id')->where('is_active', true)->whereNull('deleted_at')],
            'copy_price_overrides' => ['boolean'],
        ], ['slug.regex' => 'The web address may only contain lowercase letters, numbers and hyphens.']);

        $input = UpdateAgencyRequest::normalise($data);
        $input['tokens'] = ($data['change_colors'] ?? false) ? ($data['tokens'] ?? []) : null;

        $new = $clone->handle($agency, $input, $request->user()->id);

        if (! $request->user()->isSuperAdmin()) {
            $request->user()->agencies()->syncWithoutDetaching([$new->id]);
        }

        return redirect()->route('admin.agencies.show', $new)
            ->with('success', "{$new->name} was created as a draft copy of {$agency->name}. No leads, inquiries or quotations were copied.");
    }

    // --- Bulk CSV import ------------------------------------------------------------------------

    public function import(Request $request): Response
    {
        $this->authorizePermission('agencies.create');

        $import = $request->filled('import')
            ? AgencyImport::query()->where('user_id', $request->user()->id)->find($request->integer('import'))
            : null;

        return Inertia::render('Agencies/Import', [
            'columns' => AgencyCsvParser::COLUMNS,
            'maxRows' => AgencyCsvParser::MAX_ROWS,
            'import' => $import ? [
                'id' => $import->id,
                'filename' => $import->filename,
                'status' => $import->status,
                'total_rows' => $import->total_rows,
                'created_count' => $import->created_count,
                'failed_count' => $import->failed_count,
                'rows' => collect($import->results ?? [])->map(fn (array $row) => [
                    'line' => $row['line'],
                    'name' => $row['data']['name'] ?? '',
                    'theme' => $row['data']['theme'] ?? '',
                    'destinations' => Destination::query()->whereIn('id', $row['data']['destination_ids'] ?? [])->pluck('name')->join(', '),
                    'publish' => (bool) ($row['data']['publish'] ?? false),
                    'errors' => $row['errors'] ?? [],
                    'agency' => $row['agency'] ?? null,
                ]),
            ] : null,
            'history' => AgencyImport::query()->where('user_id', $request->user()->id)->latest()->limit(8)->get()
                ->map(fn (AgencyImport $i) => ['id' => $i->id, 'filename' => $i->filename, 'status' => $i->status, 'total_rows' => $i->total_rows, 'created_count' => $i->created_count, 'failed_count' => $i->failed_count, 'created_at' => $i->created_at?->toIso8601String()]),
            'canPublish' => $request->user()->hasPermission('agencies.publish'),
        ]);
    }

    public function template(AgencyCsvParser $parser): StreamedResponse
    {
        $this->authorizePermission('agencies.create');

        return response()->streamDownload(fn () => print $parser->template(), 'agency-import-template.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Step 1: upload + validate. Nothing is created yet – the user reviews the rows first. */
    public function upload(Request $request, AgencyCsvParser $parser): RedirectResponse
    {
        $this->authorizePermission('agencies.create');

        $request->validate(['file' => ['required', 'file', 'max:1024', 'mimes:csv,txt']]);

        $file = $request->file('file');
        $parsed = $parser->parse((string) file_get_contents($file->getRealPath()));

        if ($parsed['rows'] === []) {
            return back()->withErrors(['file' => $parsed['errors'][0] ?? 'No agencies were found in this file.']);
        }

        $import = AgencyImport::create([
            'user_id' => $request->user()->id,
            'filename' => mb_substr($file->getClientOriginalName(), 0, 200),
            'status' => 'pending',
            'total_rows' => count($parsed['rows']),
            'failed_count' => count(array_filter($parsed['rows'], fn ($row) => $row['errors'] !== [])),
            'results' => $parsed['rows'],
        ]);

        return redirect()->route('admin.agencies.import', ['import' => $import->id])
            ->with($parsed['errors'] ? 'info' : 'success', $parsed['errors'][0] ?? 'File checked. Review the rows below, then start the import.');
    }

    /** Step 2: create the valid rows (queued; each row is its own transaction and idempotent). */
    public function run(Request $request, AgencyImport $import, AuditLogger $audit): RedirectResponse
    {
        $this->authorizePermission('agencies.create');
        abort_unless($import->user_id === $request->user()->id, 404);

        if ($import->status !== 'pending') {
            return back()->with('info', 'This import has already been started.');
        }

        $valid = count(array_filter($import->results ?? [], fn ($row) => empty($row['errors'])));

        if ($valid === 0) {
            return back()->with('error', 'There are no valid rows to import. Fix the file and upload it again.');
        }

        $import->update(['status' => 'processing']);
        ImportAgencies::dispatch($import->id, $request->user()->hasPermission('agencies.publish'));
        $audit->record('agency.import_started', "Bulk import \"{$import->filename}\" started ($valid websites)");

        return redirect()->route('admin.agencies.import', ['import' => $import->id])
            ->with('success', "Creating $valid ".str('website')->plural($valid).'. This page updates when the import finishes.');
    }
}
