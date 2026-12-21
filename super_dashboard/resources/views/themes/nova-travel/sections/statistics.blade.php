{{-- Nova Travel: figures on a rounded brand panel. The real figure is in the markup; JS only animates the count-up. --}}
<section class="sec sec--tight nv-stats-sec {{ $section->visibilityClass() }}" id="{{ $section->domId }}">
    <div class="container">
        <div class="nv-stats @if ($section->has('heading')) nv-stats--titled @endif">
            @if ($section->has('heading'))
                <h2 class="nv-stats__title" data-reveal>{{ $section->text('heading') }}</h2>
            @endif
            <dl class="stats" data-reveal-group>
                @foreach ($section->get('items', []) as $item)
                    @php($numeric = preg_match('/^\d[\d,]*$/', (string) $item['value']))
                    <div class="stat" data-reveal-item>
                        <dd class="stat__value" style="margin:0">
                            <span @if ($numeric) data-counter="{{ str_replace(',', '', $item['value']) }}" @endif>{{ $item['value'] }}</span>{{ $item['suffix'] ?? '' }}
                        </dd>
                        <dt class="stat__label">{{ $item['label'] ?? '' }}</dt>
                    </div>
                @endforeach
            </dl>
        </div>
    </div>
</section>
