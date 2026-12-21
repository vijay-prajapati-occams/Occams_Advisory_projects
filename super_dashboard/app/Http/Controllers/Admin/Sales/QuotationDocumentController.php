<?php

namespace App\Http\Controllers\Admin\Sales;

use App\Actions\Quotations\QuotationLocked;
use App\Actions\Quotations\SendQuotationEmail;
use App\Models\Quotation;
use App\Services\AuditLogger;
use App\Services\Quotations\QuotationDocument;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** The customer-facing document of a quotation: HTML preview, PDF download and e-mail. */
class QuotationDocumentController extends SalesController
{
    /** The PDF layout as an HTML page (shown in an iframe on the quotation page). */
    public function preview(Quotation $quotation, QuotationDocument $document): Response
    {
        $this->authorizeRecord($quotation, 'quotations.manage');

        return response($document->html($quotation, screen: true), 200, [
            'Content-Type' => 'text/html; charset=UTF-8',
            // A static document: no scripts, no remote resources, only the dashboard may frame it.
            'Content-Security-Policy' => "default-src 'none'; style-src 'unsafe-inline'; img-src data:; frame-ancestors 'self'",
            'X-Frame-Options' => 'SAMEORIGIN',
            'Cache-Control' => 'no-store, private',
        ]);
    }

    public function pdf(Request $request, Quotation $quotation, QuotationDocument $document, AuditLogger $audit): Response
    {
        $this->authorizeRecord($quotation, 'quotations.manage');

        $pdf = $document->pdf($quotation);
        $disposition = $request->boolean('inline') ? 'inline' : 'attachment';

        $audit->record('quotation.pdf_downloaded', "PDF of quotation {$quotation->reference()} downloaded", $quotation, $quotation->agency_id);

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => $disposition.'; filename="'.$document->filename($quotation).'"',
            'Content-Length' => (string) strlen($pdf),
            'Cache-Control' => 'no-store, private',
        ]);
    }

    /** Queue the quotation e-mail to the customer (PDF attached) and mark the quotation as sent. */
    public function email(Request $request, Quotation $quotation, SendQuotationEmail $send): RedirectResponse
    {
        $this->authorizeRecord($quotation, 'quotations.manage');

        $data = $request->validate(['message' => ['nullable', 'string', 'max:3000']]);

        try {
            $send->handle($quotation, $request->user(), filled($data['message'] ?? null) ? strip_tags($data['message']) : null);
        } catch (QuotationLocked $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Quotation {$quotation->reference()} is on its way to {$quotation->customer_email}.");
    }
}
