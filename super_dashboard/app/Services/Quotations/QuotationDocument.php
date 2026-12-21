<?php

namespace App\Services\Quotations;

use App\Models\Agency;
use App\Models\Quotation;
use App\Themes\ThemeTokens;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Renders a quotation as the customer sees it – the dashboard HTML preview and the PDF share one template.
 *
 * Everything on the document comes from the quotation row and its stored snapshot, never from the
 * live agency or package, so re-rendering an old quotation always produces the same document.
 */
final class QuotationDocument
{
    /** Raster formats dompdf embeds reliably. SVG (and anything else) falls back to the agency name in type. */
    private const array RASTER_MIMES = ['image/png', 'image/jpeg', 'image/gif', 'image/webp'];

    private const int MAX_LOGO_BYTES = 3 * 1024 * 1024;

    public function __construct(
        private readonly QuotationSnapshot $snapshots,
        private readonly QuotationCalculator $calculator,
    ) {}

    /**
     * The data behind the document template.
     *
     * @return array<string, mixed>
     */
    public function data(Quotation $quotation): array
    {
        $snapshot = $quotation->snapshot ?: $this->fallbackSnapshot($quotation);
        $agency = $snapshot['agency'] ?? [];
        $calculation = $snapshot['calculation'] ?? [];
        $tokens = ThemeTokens::resolve($agency['tokens'] ?? [])->toArray();
        $currency = strtoupper((string) ($calculation['currency'] ?? $quotation->currency ?? 'USD'));

        $primary = $tokens['primary'];
        $accent = $tokens['accent'];
        // A pale panel colour: the agency's secondary colour when it is light enough, else a tint of the primary.
        $tint = ThemeTokens::luminance($tokens['secondary']) > 0.72 ? $tokens['secondary'] : self::mix($primary, '#ffffff', 0.93);

        return [
            'quotation' => $quotation,
            'reference' => $quotation->reference(),
            'issuedAt' => $quotation->sent_at ?? $quotation->created_at ?? now(),
            'agency' => [
                'name' => (string) ($agency['name'] ?? ''),
                'tagline' => $agency['tagline'] ?? null,
                'email' => $agency['email'] ?? null,
                'phone' => $agency['phone'] ?? null,
                'whatsapp' => $agency['whatsapp'] ?? null,
                'address' => $agency['address'] ?? null,
                'website' => $agency['website'] ?? null,
            ],
            'logo' => $this->logo($agency['logo'] ?? null),
            'package' => $snapshot['package'] ?? null,
            'calc' => $calculation,
            'currency' => $currency,
            'money' => fn (float|int|string|null $amount): string => $currency.' '.number_format((float) $amount, 2),
            'colors' => [
                'primary' => $primary,
                'on_primary' => ThemeTokens::readableOn($primary),
                'accent' => $accent,
                // Accent used as TEXT on white must stay legible: darken pale accents.
                'accent_text' => ThemeTokens::contrastRatio($accent, '#ffffff') >= 3 ? $accent : self::mix($accent, '#000000', 0.35),
                'tint' => $tint,
                'tint_line' => self::mix($tint, '#000000', 0.1),
            ],
        ];
    }

    /** Full HTML document. $screen = true adds the on-screen sheet styling used by the dashboard preview. */
    public function html(Quotation $quotation, bool $screen = true): string
    {
        return view('pdf.quotation', [...$this->data($quotation), 'screen' => $screen])->render();
    }

    /** The PDF as a binary string (A4 portrait). */
    public function pdf(Quotation $quotation): string
    {
        $cache = storage_path('framework/cache/dompdf');
        File::ensureDirectoryExists($cache);

        return app('dompdf.wrapper')->setOption([
            'isRemoteEnabled' => false,         // never fetch remote assets – logos are embedded as data URIs
            'isPhpEnabled' => false,
            'isJavascriptEnabled' => false,
            'isHtml5ParserEnabled' => true,
            'defaultFont' => 'DejaVu Sans',
            'dpi' => 96,
            'fontDir' => $cache,
            'fontCache' => $cache,
            'tempDir' => $cache,
            'chroot' => $cache,
        ])
            ->loadHTML($this->html($quotation, screen: false))
            ->setPaper('a4', 'portrait')
            ->output();
    }

    public function filename(Quotation $quotation): string
    {
        $agency = Str::slug((string) data_get($quotation->snapshot, 'agency.name', 'quotation')) ?: 'quotation';

        return Str::limit($agency, 40, '').'-'.Str::lower($quotation->reference()).'.pdf';
    }

    /**
     * The logo as an embeddable data URI with its display size, or null when it cannot be embedded.
     *
     * @param  array<string, mixed>|null  $logo
     * @return array{src: string, width: float, height: float}|null
     */
    private function logo(?array $logo): ?array
    {
        if (! $logo || blank($logo['path'] ?? null) || ! in_array($logo['mime_type'] ?? null, self::RASTER_MIMES, true)) {
            return null;
        }

        try {
            $disk = Storage::disk($logo['disk'] ?? config('media.disk', 'public'));

            if (! $disk->exists($logo['path']) || $disk->size($logo['path']) > self::MAX_LOGO_BYTES) {
                return null;
            }

            $bytes = (string) $disk->get($logo['path']);
            $mime = $logo['mime_type'];
            $size = @getimagesizefromstring($bytes);

            if ($size === false || $size[0] < 1 || $size[1] < 1) {
                return null;
            }

            if ($mime === 'image/webp') {
                // dompdf's WebP support depends on the GD build: convert to PNG, or give up gracefully.
                if (! function_exists('imagecreatefromstring') || ($image = @imagecreatefromstring($bytes)) === false) {
                    return null;
                }

                imagesavealpha($image, true);
                ob_start();
                imagepng($image);
                $bytes = (string) ob_get_clean();
                $mime = 'image/png';
            }
        } catch (\Throwable) {
            return null;
        }

        // Fit inside 170 × 48 pt, never upscaling beyond the natural size at 96 dpi.
        $scale = min(170 / $size[0], 48 / $size[1], 0.75);

        return [
            'src' => 'data:'.$mime.';base64,'.base64_encode($bytes),
            'width' => round($size[0] * $scale, 1),
            'height' => round($size[1] * $scale, 1),
        ];
    }

    /**
     * Legacy rows without a snapshot: derive one from the stored columns (never persisted here).
     *
     * @return array<string, mixed>
     */
    private function fallbackSnapshot(Quotation $quotation): array
    {
        $agency = Agency::query()->withTrashed()->find($quotation->agency_id);
        $quotation->loadMissing('items');

        $totals = $this->calculator->calculate([
            'adults' => $quotation->adults,
            'children' => $quotation->children,
            'adult_price' => $quotation->adult_price,
            'child_price' => $quotation->child_price,
            'items' => $quotation->items->map->only(['description', 'quantity', 'unit_price'])->all(),
            'tax_rate' => $quotation->tax_rate,
            'discount_type' => $quotation->discount_type,
            'discount_value' => $quotation->discount_value,
        ]);

        return [
            'agency' => $agency ? $this->snapshots->agency($agency) : [],
            'package' => null,
            'calculation' => ['currency' => $quotation->currency, ...$totals->toArray()],
        ];
    }

    /** Blend two #rrggbb colours: $weight = share of the SECOND colour (0 … 1). */
    private static function mix(string $from, string $to, float $weight): string
    {
        $a = ThemeTokens::rgb($from);
        $b = ThemeTokens::rgb($to);

        return sprintf('#%02x%02x%02x', ...array_map(
            fn (int $i) => (int) round($a[$i] * (1 - $weight) + $b[$i] * $weight),
            [0, 1, 2],
        ));
    }
}
