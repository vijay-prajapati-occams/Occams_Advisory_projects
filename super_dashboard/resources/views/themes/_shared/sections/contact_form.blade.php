@php
    $agency = $site->agency;
    $showDetails = $section->bool('show_contact_details') && ($agency->hasContactDetails() || $site->businessHours());
@endphp
<section class="sec {{ $section->visibilityClass() }}" id="{{ $section->domId }}">
    <div class="container">
        <div class="contact @if ($showDetails) contact--with-details @endif">
            <div class="contact__details">
                @include($site->view('partials.section-head'), ['section' => $section, 'modifier' => ''])

                {{-- Only details the agency actually supplied are shown – nothing is invented. --}}
                @if ($showDetails)
                    <ul class="contact-list" data-reveal-group>
                        @if ($agency->phone)
                            <li data-reveal-item>{{ icon('phone') }}<span><span class="contact-list__label">Phone</span><a href="tel:{{ preg_replace('/[^0-9+]/', '', $agency->phone) }}">{{ $agency->phone }}</a></span></li>
                        @endif
                        @if ($agency->email)
                            <li data-reveal-item>{{ icon('mail') }}<span><span class="contact-list__label">Email</span><a href="mailto:{{ $agency->email }}">{{ $agency->email }}</a></span></li>
                        @endif
                        @if ($site->whatsappLink())
                            <li data-reveal-item>{{ icon('whatsapp') }}<span><span class="contact-list__label">WhatsApp</span><a href="{{ $site->whatsappLink() }}" target="_blank" rel="noopener">{{ $agency->whatsapp }}</a></span></li>
                        @endif
                        @if ($address = $agency->fullAddress())
                            <li data-reveal-item>{{ icon('map-pin') }}<span><span class="contact-list__label">Office</span>{{ $address }}</span></li>
                        @endif
                    </ul>

                    @if ($hours = $site->businessHours())
                        <div data-reveal>
                            <p class="contact-list__label" style="margin-bottom:.6rem">Business hours</p>
                            <dl class="hours">
                                @foreach ($hours as $row)
                                    <div><dt>{{ $row['label'] }}</dt><dd>{{ $row['value'] }}</dd></div>
                                @endforeach
                            </dl>
                        </div>
                    @endif
                @endif
            </div>

            <div class="panel" data-reveal>
                @include($site->view('partials.inquiry-form'), ['formId' => 'contact-'.$section->index, 'type' => 'inquiry', 'package' => null])
            </div>
        </div>
    </div>
</section>
