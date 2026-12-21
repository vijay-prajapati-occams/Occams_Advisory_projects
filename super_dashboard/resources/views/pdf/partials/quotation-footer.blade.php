{{-- Agency contact line: only the details the agency actually provided are printed. --}}
<div class="footer">
    <div class="inner">
        <table>
            <tr>
                <td>
                    <span class="name">{{ $agency['name'] }}</span>@if ($agency['address']) &nbsp;·&nbsp; {{ $agency['address'] }}@endif
                    @if ($contact || $agency['whatsapp'])
                        <br>
                        @foreach (array_filter([
                            $agency['phone'] ? 'Tel '.$agency['phone'] : null,
                            $agency['whatsapp'] ? 'WhatsApp '.$agency['whatsapp'] : null,
                            $agency['email'],
                            $agency['website'],
                        ]) as $line)
                            @if (! $loop->first) &nbsp;·&nbsp; @endif{{ $line }}
                        @endforeach
                    @endif
                </td>
                <td class="right nowrap" style="width: 120pt;">
                    {{ $reference }}@unless ($screen)<br>Page <span class="pagenum"></span>@endunless
                </td>
            </tr>
        </table>
    </div>
</div>
