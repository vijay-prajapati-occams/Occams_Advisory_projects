<?php

namespace App\Http\Controllers\Site;

use App\Actions\Leads\SubmitInquiry;
use App\Http\Controllers\Controller;
use App\Http\Requests\Site\StoreInquiryRequest;
use App\Site\SiteContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class InquiryController extends Controller
{
    public function store(StoreInquiryRequest $request, SiteContext $site, SubmitInquiry $submit): JsonResponse|RedirectResponse
    {
        $thankYou = $site->url->to('/thank-you');

        if ($site->isPreview) {
            // Previews must never create real leads.
            $message = 'Preview mode: the form works, but submissions are not saved until the website is published.';

            return $request->expectsJson()
                ? response()->json(['message' => $message, 'preview' => true])
                : back()->with('inquiry_notice', $message);
        }

        $submit->handle($site->agency, $request->validated(), [
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        $message = 'Thank you — your inquiry has been sent. We will be in touch shortly.';

        return $request->expectsJson()
            ? response()->json(['message' => $message, 'redirect' => $thankYou])
            : redirect($thankYou)->with('inquiry_notice', $message);
    }
}
