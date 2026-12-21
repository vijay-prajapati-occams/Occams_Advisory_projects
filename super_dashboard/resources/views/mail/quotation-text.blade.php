Dear {!! $quotation->customer_name !!},

@if ($personalMessage)
{!! $personalMessage !!}
@else
Thank you for your interest in travelling with {!! $agency['name'] !!}. Your personalised quotation{!! $quotation->package_title ? ' for '.$quotation->package_title : '' !!} is attached to this e-mail as a PDF.
@endif

Quotation {!! $reference !!}
@if ($quotation->destination)
Destination: {!! $quotation->destination !!}
@endif
@if ($quotation->travel_start)
Travel dates: {!! $quotation->travel_start->format('j M Y') !!}{!! $quotation->travel_end ? ' - '.$quotation->travel_end->format('j M Y') : '' !!}
@endif
Total: {!! $total !!}
@if ($quotation->valid_until)
Valid until: {!! $quotation->valid_until->format('j F Y') !!}
@endif

Kind regards,
{!! $agency['name'] !!}
@foreach (array_filter([$agency['phone'] ? 'Tel '.$agency['phone'] : null, $agency['email'], $agency['website']]) as $line)
{!! $line !!}
@endforeach
