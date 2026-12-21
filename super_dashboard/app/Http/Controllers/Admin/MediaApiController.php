<?php

namespace App\Http\Controllers\Admin;

use App\Models\Agency;
use App\Models\MediaAsset;
use App\Services\Media\MediaLibrary;
use App\Support\Admin\TableQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

/**
 * JSON endpoints behind the dashboard's media picker (browse + upload).
 * The full Media Library screen lives in MediaLibraryController.
 */
class MediaApiController extends AdminController
{
    /** Assets the current user may attach: the shared library plus the given agency's own uploads. */
    public function browse(Request $request): JsonResponse
    {
        $user = $request->user();
        abort_unless($user->hasPermission('media.manage') || $user->hasPermission('content.manage') || $user->hasPermission('catalog.manage') || $user->hasPermission('agencies.create'), 403);

        $data = $request->validate([
            'agency_id' => ['nullable', 'integer'],
            'search' => ['nullable', 'string', 'max:80'],
            'folder' => ['nullable', 'string', 'max:120'],
            'kind' => ['nullable', Rule::in(['image', 'video'])],
        ]);

        $agencyId = $data['agency_id'] ?? null;

        if ($agencyId !== null) {
            abort_unless($user->canAccessAgency((int) $agencyId), 403);
        }

        $assets = MediaAsset::query()
            ->usableBy($agencyId)
            ->when($data['kind'] ?? 'image', fn ($q, $kind) => $q->where('kind', $kind))
            ->when($data['folder'] ?? null, fn ($q, $folder) => $q->where('folder', $folder))
            ->when($data['search'] ?? null, function ($q, $term): void {
                $like = TableQuery::like($term);
                $q->where(fn ($w) => $w
                    ->whereRaw('lower(coalesce(title, \'\')) like ?', [$like])
                    ->orWhereRaw('lower(coalesce(alt_text, \'\')) like ?', [$like])
                    ->orWhereRaw('lower(coalesce(original_name, \'\')) like ?', [$like])
                    ->orWhereRaw('lower(folder) like ?', [$like])
                    ->orWhereRaw('lower(coalesce(tags::text, \'\')) like ?', [$like]));
            })
            ->where('folder', '!=', 'wizard-uploads')
            ->latest('id')
            ->paginate(36);

        return response()->json([
            'data' => $assets->getCollection()->map->toSummary(),
            'next_page' => $assets->hasMorePages() ? $assets->currentPage() + 1 : null,
            'total' => $assets->total(),
            'folders' => MediaAsset::query()->usableBy($agencyId)->where('folder', '!=', 'wizard-uploads')
                ->distinct()->orderBy('folder')->pluck('folder'),
        ]);
    }

    /** Upload one file. agency_id NULL = shared library (Super Admin / media managers only). */
    public function store(Request $request, MediaLibrary $library): JsonResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'file' => ['required', 'file', 'max:'.config('media.max_video_kb')],
            'agency_id' => ['nullable', 'integer', 'exists:agencies,id'],
            'folder' => ['nullable', 'string', 'max:120', 'regex:/^[a-z0-9][a-z0-9\/_-]*$/i'],
            'alt_text' => ['nullable', 'string', 'max:500'],
            // Wizard uploads are parked in a holding folder until the website is generated.
            'context' => ['nullable', Rule::in(['wizard', 'library'])],
        ]);

        $agencyId = $data['agency_id'] ?? null;
        $isWizard = ($data['context'] ?? null) === 'wizard';

        if ($agencyId !== null) {
            $agency = Agency::findOrFail($agencyId);
            abort_unless($user->canAccessAgency($agency) && ($user->hasPermission('content.manage') || $user->hasPermission('media.manage')), 403);
        } elseif ($isWizard) {
            Gate::authorize('agencies.create');
        } else {
            abort_unless($user->hasPermission('media.manage') || $user->hasPermission('catalog.manage'), 403);
            abort_unless($user->isSuperAdmin() || $user->hasPermission('catalog.manage'), 403, 'Only catalogue managers can add to the shared library.');
        }

        $file = $request->file('file');

        if (str_starts_with((string) $file->getMimeType(), 'image/') && $file->getSize() > config('media.max_image_kb') * 1024) {
            return response()->json(['message' => 'Images must be smaller than '.round(config('media.max_image_kb') / 1024).' MB.', 'errors' => ['file' => ['The image is too large.']]], 422);
        }

        $asset = $library->storeUpload($file, [
            'folder' => $isWizard ? 'wizard-uploads' : ($data['folder'] ?? 'general'),
            'alt_text' => $data['alt_text'] ?? null,
        ], $agencyId, $user->id);

        return response()->json(['data' => $asset->toSummary()], 201);
    }
}
