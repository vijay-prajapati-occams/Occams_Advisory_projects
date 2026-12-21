{{--
    Quotation document – one template for the dashboard preview ($screen = true) and the dompdf PDF ($screen = false).
    dompdf understands CSS 2.1 only: layout is done with tables, sizes are in pt, and nothing is loaded remotely.
    Every value comes from the quotation row + its stored snapshot (see App\Services\Quotations\QuotationDocument).
--}}
@php
    /** @var \App\Models\Quotation $quotation */
    $hotels = collect($quotation->hotels ?? [])->filter(fn ($h) => filled($h['name'] ?? null))->values();
    $activities = collect($quotation->activities ?? [])->filter()->values();
    $transfers = collect($quotation->transfers ?? [])->filter()->values();
    $items = collect($calc['items'] ?? []);
    $adults = (int) ($calc['adults'] ?? $quotation->adults);
    $children = (int) ($calc['children'] ?? $quotation->children);
    $title = $quotation->package_title ?: ($package['title'] ?? null);
    $number = fn ($value) => rtrim(rtrim(number_format((float) $value, 2), '0'), '.');
    $travellers = trim($adults.' '.($adults === 1 ? 'adult' : 'adults').($children > 0 ? ', '.$children.' '.($children === 1 ? 'child' : 'children') : ''));
    $dates = $quotation->travel_start
        ? $quotation->travel_start->format('j M Y').($quotation->travel_end ? ' – '.$quotation->travel_end->format('j M Y') : '')
        : null;
    $nights = $quotation->travel_start && $quotation->travel_end ? (int) $quotation->travel_start->diffInDays($quotation->travel_end) : null;
    $contact = array_filter([$agency['phone'], $agency['email'], $agency['website']]);
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Quotation {{ $reference }} – {{ $agency['name'] }}</title>
    <style>
        @page { margin: 40pt 0 62pt 0; }

        * { box-sizing: border-box; }
        html, body { margin: 0; padding: 0; }
        body { font-family: 'DejaVu Sans', Helvetica, Arial, sans-serif; font-size: 8.6pt; line-height: 1.45; color: #1f2733; }
        table { border-collapse: collapse; width: 100%; }
        td, th { vertical-align: top; text-align: left; padding: 0; }
        p { margin: 0; }
        h1, h2, h3 { margin: 0; font-weight: bold; }

        .wrap { padding: 0 44pt; }
        .muted { color: #6b7380; }
        .right { text-align: right; }
        .nowrap { white-space: nowrap; }

        /* Brand bar bleeding into the top page margin (first page only). */
        .bar { margin-top: -40pt; height: 9pt; background: {{ $colors['primary'] }}; }
        .bar-accent { height: 2.5pt; background: {{ $colors['accent'] }}; }

        .head { margin-top: 26pt; }
        .brand-name { font-size: 17pt; line-height: 1.15; font-weight: bold; color: {{ $colors['primary'] }}; letter-spacing: 0.2pt; }
        .brand-tagline { margin-top: 3pt; font-size: 8pt; color: #6b7380; }
        .doc-title { font-size: 20pt; line-height: 1; font-weight: bold; letter-spacing: 2.5pt; color: {{ $colors['primary'] }}; text-align: right; }
        .doc-ref { margin-top: 6pt; font-size: 10pt; font-weight: bold; color: {{ $colors['accent_text'] }}; text-align: right; }
        .doc-status { margin-top: 3pt; font-size: 7.5pt; color: #6b7380; text-align: right; text-transform: uppercase; letter-spacing: 1pt; }

        .meta { margin-top: 20pt; background: {{ $colors['tint'] }}; }
        .meta td { padding: 9pt 12pt; border-left: 1pt solid {{ $colors['tint_line'] }}; }
        .meta td.first { border-left: 0; }
        .label { font-size: 6.6pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.9pt; color: #6b7380; }
        .value { margin-top: 2pt; font-size: 9pt; font-weight: bold; color: #1f2733; }

        .parties { margin-top: 20pt; }
        .parties td.col { width: 50%; padding-right: 16pt; }
        .parties td.col-last { padding-right: 0; padding-left: 16pt; border-left: 1pt solid #e4e6ea; }
        .section-title { font-size: 7pt; font-weight: bold; text-transform: uppercase; letter-spacing: 1.1pt; color: {{ $colors['accent_text'] }}; padding-bottom: 5pt; }
        .customer { font-size: 12pt; font-weight: bold; color: #1f2733; line-height: 1.25; }
        .kv td { padding: 1.5pt 0; font-size: 8.6pt; }
        .kv td.k { width: 78pt; color: #6b7380; }

        .block { margin-top: 20pt; }
        .package-title { font-size: 11.5pt; font-weight: bold; color: {{ $colors['primary'] }}; }
        .package-summary { margin-top: 4pt; color: #3d4551; }

        .grid th { font-size: 6.8pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.8pt; color: #4b5360; background: {{ $colors['tint'] }}; padding: 6.5pt 9pt; border-bottom: 1pt solid {{ $colors['tint_line'] }}; }
        .grid td { padding: 7pt 9pt; border-bottom: 0.6pt solid #e4e6ea; }
        .grid th.right, .grid td.right { text-align: right; }
        .grid .item { font-weight: bold; color: #1f2733; }
        .grid .sub { font-size: 7.6pt; color: #6b7380; }

        .lists td.col { width: 50%; padding-right: 16pt; }
        .lists td.col-last { padding-right: 0; padding-left: 16pt; }
        .bullets td { padding: 2pt 0; font-size: 8.6pt; }
        .bullets td.dot { width: 10pt; color: {{ $colors['accent_text'] }}; font-weight: bold; }

        .totals { margin-top: 10pt; page-break-inside: avoid; }
        .totals td.spacer { width: 54%; }
        .totals .sum td { padding: 4.5pt 9pt; font-size: 8.8pt; }
        .totals .sum td.amount { text-align: right; white-space: nowrap; }
        .totals .sum tr.grand td { background: {{ $colors['primary'] }}; color: {{ $colors['on_primary'] }}; font-size: 11pt; font-weight: bold; padding: 9pt; }
        .totals .sum tr.rule td { border-top: 0.6pt solid #e4e6ea; }

        .validity { margin-top: 18pt; padding: 9pt 12pt; border-left: 2.5pt solid {{ $colors['accent'] }}; background: {{ $colors['tint'] }}; page-break-inside: avoid; }
        .prose { color: #3d4551; font-size: 8.2pt; line-height: 1.55; }

        .footer { font-size: 7.4pt; color: #6b7380; }
        .footer .inner { margin: 0 44pt; padding-top: 9pt; border-top: 0.6pt solid #d9dce1; }
        .footer .name { font-weight: bold; color: #1f2733; }
        .pagenum:after { content: counter(page); }

        @if ($screen)
            html { background: #ffffff; }
            .sheet { width: 595pt; margin: 0 auto; background: #ffffff; padding-top: 40pt; }
            .footer { padding: 26pt 0 24pt; }
        @else
            .footer { position: fixed; left: 0; right: 0; bottom: -62pt; height: 62pt; }
            .footer .inner { margin-top: 12pt; }
        @endif
    </style>
</head>
<body>
    @unless ($screen)
        @include('pdf.partials.quotation-footer')
    @endunless

    <div class="sheet">
        <div class="bar"></div>
        <div class="bar-accent"></div>

        <div class="wrap">
            {{-- Identity --}}
            <table class="head">
                <tr>
                    <td style="width: 58%; vertical-align: middle;">
                        @if ($logo)
                            <img src="{{ $logo['src'] }}" alt="{{ $agency['name'] }}" style="width: {{ $logo['width'] }}pt; height: {{ $logo['height'] }}pt;">
                            @if ($agency['tagline'])
                                <p class="brand-tagline">{{ $agency['name'] }}</p>
                            @endif
                        @else
                            {{-- No embeddable logo (missing or SVG): the agency name set in type. --}}
                            <p class="brand-name">{{ $agency['name'] }}</p>
                            @if ($agency['tagline'])
                                <p class="brand-tagline">{{ $agency['tagline'] }}</p>
                            @endif
                        @endif
                    </td>
                    <td style="vertical-align: middle;">
                        <p class="doc-title">QUOTATION</p>
                        <p class="doc-ref">{{ $reference }}</p>
                        @if ($quotation->version > 1)
                            <p class="doc-status">Revision {{ $quotation->version }}</p>
                        @endif
                    </td>
                </tr>
            </table>

            <table class="meta">
                <tr>
                    <td class="first">
                        <p class="label">Quotation no.</p>
                        <p class="value">{{ $reference }}</p>
                    </td>
                    <td>
                        <p class="label">Date issued</p>
                        <p class="value">{{ $issuedAt->format('j M Y') }}</p>
                    </td>
                    <td>
                        <p class="label">Valid until</p>
                        <p class="value">{{ $quotation->valid_until?->format('j M Y') ?? 'On request' }}</p>
                    </td>
                    <td>
                        <p class="label">Total</p>
                        <p class="value">{{ $money($calc['total'] ?? $quotation->total) }}</p>
                    </td>
                </tr>
            </table>

            {{-- Customer + trip --}}
            <table class="parties">
                <tr>
                    <td class="col">
                        <p class="section-title">Prepared for</p>
                        <p class="customer">{{ $quotation->customer_name }}</p>
                        @if ($quotation->customer_email)
                            <p style="margin-top: 3pt;">{{ $quotation->customer_email }}</p>
                        @endif
                        @if ($quotation->customer_phone)
                            <p>{{ $quotation->customer_phone }}</p>
                        @endif
                    </td>
                    <td class="col col-last">
                        <p class="section-title">Trip details</p>
                        <table class="kv">
                            @if ($quotation->destination)
                                <tr><td class="k">Destination</td><td>{{ $quotation->destination }}</td></tr>
                            @endif
                            @if ($dates)
                                <tr><td class="k">Travel dates</td><td>{{ $dates }}@if ($nights) <span class="muted">({{ $nights }} {{ $nights === 1 ? 'night' : 'nights' }})</span>@endif</td></tr>
                            @elseif (! empty($package['duration']))
                                <tr><td class="k">Duration</td><td>{{ $package['duration'] }}</td></tr>
                            @endif
                            <tr><td class="k">Travellers</td><td>{{ $travellers }}</td></tr>
                        </table>
                    </td>
                </tr>
            </table>

            {{-- Package --}}
            @if ($title)
                <div class="block">
                    <p class="section-title">Your trip</p>
                    <p class="package-title">{{ $title }}</p>
                    @if (! empty($package['summary']))
                        <p class="package-summary">{{ $package['summary'] }}</p>
                    @endif
                </div>
            @endif

            {{-- Accommodation --}}
            @if ($hotels->isNotEmpty())
                <div class="block">
                    <p class="section-title">Accommodation</p>
                    <table class="grid">
                        <thead>
                            <tr>
                                <th>Hotel</th>
                                <th style="width: 24%;">Location</th>
                                <th style="width: 26%;">Room type</th>
                                <th class="right" style="width: 11%;">Nights</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($hotels as $hotel)
                                <tr>
                                    <td class="item">{{ $hotel['name'] }}</td>
                                    <td>{{ ($hotel['location'] ?? null) ?: '—' }}</td>
                                    <td>{{ ($hotel['room_type'] ?? null) ?: '—' }}</td>
                                    <td class="right">{{ ($hotel['nights'] ?? null) ?: '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            {{-- Activities + transfers --}}
            @if ($activities->isNotEmpty() || $transfers->isNotEmpty())
                <table class="lists block">
                    <tr>
                        @foreach ([['Activities & experiences', $activities], ['Transfers', $transfers]] as $index => [$heading, $list])
                            @if ($list->isNotEmpty())
                                <td class="col {{ $index === 1 && $activities->isNotEmpty() ? 'col-last' : '' }}" @if ($activities->isEmpty() || $transfers->isEmpty()) style="width: 100%; padding: 0;" @endif>
                                    <p class="section-title">{{ $heading }}</p>
                                    <table class="bullets">
                                        @foreach ($list as $line)
                                            <tr><td class="dot">•</td><td>{{ $line }}</td></tr>
                                        @endforeach
                                    </table>
                                </td>
                            @endif
                        @endforeach
                    </tr>
                </table>
            @endif

            {{-- Price --}}
            <div class="block">
                <p class="section-title">Price breakdown</p>
                <table class="grid">
                    <thead>
                        <tr>
                            <th>Description</th>
                            <th class="right" style="width: 10%;">Qty</th>
                            <th class="right" style="width: 21%;">Unit price</th>
                            <th class="right" style="width: 22%;">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($adults > 0)
                            <tr>
                                <td><span class="item">{{ $title ?: 'Travel arrangements' }}</span><br><span class="sub">Price per adult</span></td>
                                <td class="right">{{ $adults }}</td>
                                <td class="right nowrap">{{ $money($calc['adult_price'] ?? 0) }}</td>
                                <td class="right nowrap">{{ $money($calc['adults_total'] ?? 0) }}</td>
                            </tr>
                        @endif
                        @if ($children > 0)
                            <tr>
                                <td><span class="item">{{ $title ?: 'Travel arrangements' }}</span><br><span class="sub">Price per child</span></td>
                                <td class="right">{{ $children }}</td>
                                <td class="right nowrap">{{ $money($calc['child_price'] ?? 0) }}</td>
                                <td class="right nowrap">{{ $money($calc['children_total'] ?? 0) }}</td>
                            </tr>
                        @endif
                        @foreach ($items as $item)
                            <tr>
                                <td class="item">{{ $item['description'] }}</td>
                                <td class="right">{{ $number($item['quantity']) }}</td>
                                <td class="right nowrap">{{ $money($item['unit_price']) }}</td>
                                <td class="right nowrap">{{ $money($item['total']) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <table class="totals">
                    <tr>
                        <td class="spacer"></td>
                        <td>
                            <table class="sum">
                                <tr>
                                    <td>Subtotal</td>
                                    <td class="amount">{{ $money($calc['subtotal'] ?? 0) }}</td>
                                </tr>
                                @if (($calc['discount_amount'] ?? 0) > 0)
                                    <tr>
                                        <td>Discount @if (($calc['discount_type'] ?? '') === 'percent')<span class="muted">({{ $number($calc['discount_value']) }}%)</span>@endif</td>
                                        <td class="amount">− {{ $money($calc['discount_amount']) }}</td>
                                    </tr>
                                @endif
                                @if (($calc['tax_rate'] ?? 0) > 0)
                                    <tr>
                                        <td>Taxes <span class="muted">({{ $number($calc['tax_rate']) }}%)</span></td>
                                        <td class="amount">{{ $money($calc['tax_amount'] ?? 0) }}</td>
                                    </tr>
                                @endif
                                <tr class="grand">
                                    <td>Total</td>
                                    <td class="amount">{{ $money($calc['total'] ?? 0) }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </div>

            {{-- Validity --}}
            <div class="validity">
                @if ($quotation->valid_until)
                    <p><strong>This quotation is valid until {{ $quotation->valid_until->format('j F Y') }}.</strong></p>
                    <p class="muted" style="margin-top: 2pt;">Prices and availability are confirmed at the time of booking and may change after this date.</p>
                @else
                    <p><strong>Prices and availability are subject to confirmation at the time of booking.</strong></p>
                @endif
            </div>

            @if (filled($quotation->notes))
                <div class="block">
                    <p class="section-title">Notes</p>
                    <p class="prose">{!! nl2br(e($quotation->notes)) !!}</p>
                </div>
            @endif

            @if (filled($quotation->terms))
                <div class="block">
                    <p class="section-title">Terms &amp; conditions</p>
                    <p class="prose">{!! nl2br(e($quotation->terms)) !!}</p>
                </div>
            @endif
        </div>

        @if ($screen)
            @include('pdf.partials.quotation-footer')
        @endif
    </div>
</body>
</html>
