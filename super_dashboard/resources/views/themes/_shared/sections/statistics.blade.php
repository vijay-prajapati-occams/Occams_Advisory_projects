<section class="sec sec--tight sec--dark {{ $section->visibilityClass() }}" id="{{ $section->domId }}">
    <div class="container">
        @if ($section->has('heading'))
            <div class="sec-head"><h2 class="sec-title" data-split>{{ $section->text('heading') }}</h2></div>
        @endif
        <dl class="stats" data-reveal-group>
            @foreach ($section->get('items', []) as $item)
                @php($numeric = preg_match('/^\d[\d,]*$/', (string) $item['value']))
                <div class="stat" data-reveal-item>
                    {{-- The real figure is in the markup; JS only animates the count-up. --}}
                    <dd class="stat__value" style="margin:0">
                        <span @if ($numeric) data-counter="{{ str_replace(',', '', $item['value']) }}" @endif>{{ $item['value'] }}</span>{{ $item['suffix'] ?? '' }}
                    </dd>
                    <dt class="stat__label">{{ $item['label'] ?? '' }}</dt>
                </div>
            @endforeach
        </dl>
    </div>
</section>
