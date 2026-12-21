{{-- Customer e-mail for a quotation. Table layout + inline styles for mail clients; all values are escaped. --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quotation {{ $reference }}</title>
</head>
<body style="margin:0;padding:0;background:#f3f2ee;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Helvetica,Arial,sans-serif;color:#1f2733;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f3f2ee;">
    <tr>
        <td align="center" style="padding:32px 16px;">
            <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="width:100%;max-width:600px;background:#ffffff;border-radius:10px;overflow:hidden;border:1px solid #e4e2db;">
                <tr>
                    <td style="background:{{ $colors['primary'] }};padding:22px 32px;border-bottom:3px solid {{ $colors['accent'] }};">
                        <p style="margin:0;font-size:18px;font-weight:700;letter-spacing:0.2px;color:{{ $colors['on_primary'] }};">{{ $agency['name'] }}</p>
                    </td>
                </tr>
                <tr>
                    <td style="padding:32px 32px 8px;">
                        <p style="margin:0 0 14px;font-size:15px;line-height:1.6;">Dear {{ $quotation->customer_name }},</p>
                        @if ($personalMessage)
                            <p style="margin:0 0 14px;font-size:15px;line-height:1.6;">{!! nl2br(e($personalMessage)) !!}</p>
                        @else
                            <p style="margin:0 0 14px;font-size:15px;line-height:1.6;">
                                Thank you for your interest in travelling with {{ $agency['name'] }}. Your personalised quotation
                                @if ($quotation->package_title) for <strong>{{ $quotation->package_title }}</strong> @endif
                                is attached to this e-mail as a PDF.
                            </p>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td style="padding:8px 32px 8px;">
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:{{ $colors['tint'] }};border-radius:8px;">
                            <tr>
                                <td style="padding:16px 20px;font-size:13px;line-height:1.7;color:#3d4551;">
                                    <strong style="color:#1f2733;">Quotation {{ $reference }}</strong><br>
                                    @if ($quotation->destination) Destination: {{ $quotation->destination }}<br> @endif
                                    @if ($quotation->travel_start) Travel dates: {{ $quotation->travel_start->format('j M Y') }}@if ($quotation->travel_end) – {{ $quotation->travel_end->format('j M Y') }}@endif<br> @endif
                                    Travellers: {{ $quotation->adults }} {{ $quotation->adults === 1 ? 'adult' : 'adults' }}@if ($quotation->children > 0), {{ $quotation->children }} {{ $quotation->children === 1 ? 'child' : 'children' }}@endif<br>
                                    @if ($quotation->valid_until) Valid until: {{ $quotation->valid_until->format('j F Y') }}<br> @endif
                                </td>
                                <td align="right" valign="middle" style="padding:16px 20px;white-space:nowrap;">
                                    <span style="font-size:11px;text-transform:uppercase;letter-spacing:1px;color:#6b7380;">Total</span><br>
                                    <span style="font-size:20px;font-weight:700;color:{{ $colors['primary'] }};">{{ $total }}</span>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td style="padding:16px 32px 30px;">
                        <p style="margin:0;font-size:15px;line-height:1.6;">
                            @if ($replyTo)
                                If you have any questions or would like to adjust the itinerary, simply reply to this e-mail.
                            @else
                                If you have any questions or would like to adjust the itinerary, please get in touch with us.
                            @endif
                        </p>
                        <p style="margin:18px 0 0;font-size:15px;line-height:1.6;">Kind regards,<br><strong>{{ $agency['name'] }}</strong></p>
                    </td>
                </tr>
                @php($details = array_filter([$agency['phone'] ? 'Tel '.$agency['phone'] : null, $agency['whatsapp'] ? 'WhatsApp '.$agency['whatsapp'] : null, $agency['email'], $agency['website'], $agency['address']]))
                @if ($details)
                    <tr>
                        <td style="padding:16px 32px;border-top:1px solid #e4e2db;font-size:12px;line-height:1.6;color:#6b7380;">
                            {{ implode('  ·  ', $details) }}
                        </td>
                    </tr>
                @endif
            </table>
        </td>
    </tr>
</table>
</body>
</html>
