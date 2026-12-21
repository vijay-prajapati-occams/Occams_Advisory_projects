<?php

namespace App\Http\Controllers\Admin;

use App\Models\Agency;
use App\Site\SiteContextFactory;
use App\Site\SiteRenderer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Renders an agency website inside the dashboard, mounted under /admin/agencies/{id}/preview.
 * It is the real site engine in preview mode (draft content, never indexable), protected by the
 * dashboard session, so unpublished websites can be reviewed without any public URL.
 */
class AgencyPreviewController extends AdminController
{
    public function show(Request $request, Agency $agency, SiteContextFactory $sites, ?string $path = null): Response
    {
        $this->authorizeAgency($agency, 'agencies.view');

        $sites->boot($agency, preview: true, base: route('admin.agencies.preview', ['agency' => $agency->id], false), request: $request);

        $response = app(SiteRenderer::class)->dispatch($request, (string) $path);
        $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        $response->headers->set('Cache-Control', 'no-store, private');

        return $response;
    }

    /** Forms inside a preview never create leads. */
    public function inquiry(Request $request, Agency $agency): JsonResponse|RedirectResponse
    {
        $this->authorizeAgency($agency, 'agencies.view');

        $message = 'Preview mode: the form works, but submissions are only saved on the live website.';

        return $request->expectsJson()
            ? response()->json(['message' => $message, 'preview' => true])
            : back()->with('inquiry_notice', $message);
    }
}
