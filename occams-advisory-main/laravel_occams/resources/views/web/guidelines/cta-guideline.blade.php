@extends('layouts.new-layout')

@section('title', 'CTA Button System — Design Guidelines')

@section('meta_description', '')

@section('meta_keywords', '')

@push('top_css')
@endpush

@section('content')
    <div class="spacing"></div>
    <div class="spacing"></div>

    <div class="cta-guideline-page">

        {{-- ── Hero ── --}}
        <div class="cta-page-hero">
            <div class="container">
                <h1 class="cta-hero-title heading-plus">Design System CTA Button
                    System</h1>
                <p class="body-small">Three sizes, three variants. Each button is
                    shown with its class name for quick reference.</p>
            </div>
        </div>

        {{-- ── Button Grid ── --}}
        <div class="container">
            <div class="row g-0">

                {{-- Small --}}
                <div class="col-lg-4">
                    <div class="cta-col-inner">
                        <div class="cta-size-col">

                            <div class="cta-size-header">
                                <p class="cta-size-label">Small</p>
                                <span class="cta-size-badge">SM</span>
                            </div>

                            {{-- Button + Icon --}}
                            <div class="cta-variant-card">
                                <div class="cta-variant-header">
                                    <span class="cta-variant-name">Button +
                                        Icon</span>
                                    <span
                                        class="cta-variant-class">small-btn-icon</span>
                                </div>
                                <div
                                    class="cta-demo-surface cta-demo-surface--light">
                                    <a
                                        href="#"
                                        class="d-inline-flex align-items-center text-white rounded-pill gap-2 small-btn-icon cta-small"
                                    >
                                        Button
                                        <img
                                            src="{{ asset('assets/images/2026/icons/arrow.svg') }}"
                                            alt="Arrow Right"
                                            class="icon"
                                        />
                                    </a>
                                </div>
                            </div>

                            {{-- Text Only --}}
                            <div class="cta-variant-card">
                                <div class="cta-variant-header">
                                    <span class="cta-variant-name">Text Only</span>
                                    <span class="cta-variant-class">small-btn</span>
                                </div>
                                <div
                                    class="cta-demo-surface cta-demo-surface--light">
                                    <a
                                        href="#"
                                        class="d-inline-flex align-items-center text-white rounded-pill small-btn btn-professional cta-small"
                                    >
                                        Button
                                    </a>
                                </div>
                            </div>

                            {{-- Icon Only --}}
                            <div class="cta-variant-card">
                                <div class="cta-variant-header">
                                    <span class="cta-variant-name">Icon Only</span>
                                    <span
                                        class="cta-variant-class">small-icon</span>
                                </div>
                                <div
                                    class="cta-demo-surface cta-demo-surface--dark">
                                    <div
                                        class="d-inline-flex align-items-center rounded-3">
                                        <a
                                            href="#"
                                            class="d-flex align-items-center justify-content-center bg-none small-icon cta-small"
                                        >
                                            <img
                                                src="{{ asset('assets/images/2026/icons/btn-arrow-2.svg') }}"
                                                alt="Arrow Right"
                                            />
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="cta-spec-strip">
                                <div class="cta-spec-item">
                                    <span class="cta-spec-key">Padding</span>
                                    <span class="cta-spec-val">11px 25px</span>
                                </div>
                                <div class="cta-spec-item">
                                    <span class="cta-spec-key">Icon size</span>
                                    <span class="cta-spec-val">28 × 28</span>
                                </div>
                                <div class="cta-spec-item">
                                    <span class="cta-spec-key">Icon btn</span>
                                    <span class="cta-spec-val">32 × 32</span>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Regular --}}
                <div class="col-lg-4">
                    <div class="cta-col-inner-mid">
                        <div class="cta-size-col">

                            <div class="cta-size-header">
                                <p class="cta-size-label">Regular</p>
                                <span class="cta-size-badge">MD</span>
                            </div>

                            {{-- Button + Icon --}}
                            <div class="cta-variant-card">
                                <div class="cta-variant-header">
                                    <span class="cta-variant-name">Button +
                                        Icon</span>
                                    <span
                                        class="cta-variant-class">regular-btn-icon</span>
                                </div>
                                <div
                                    class="cta-demo-surface cta-demo-surface--light">
                                    <a
                                        href=""
                                        class="d-inline-flex align-items-center text-white rounded-pill gap-2 regular-btn-icon cta-medium"
                                    >
                                        Button
                                        <img
                                            src="{{ asset('assets/images/2026/icons/arrow.svg') }}"
                                            alt="Arrow Right"
                                            class="icon"
                                        />
                                    </a>
                                </div>
                            </div>

                            {{-- Text Only --}}
                            <div class="cta-variant-card">
                                <div class="cta-variant-header">
                                    <span class="cta-variant-name">Text Only</span>
                                    <span
                                        class="cta-variant-class">regular-btn</span>
                                </div>
                                <div
                                    class="cta-demo-surface cta-demo-surface--light">
                                    <a
                                        href=""
                                        class="d-inline-flex align-items-center text-white rounded-pill regular-btn btn-professional cta-medium"
                                    >
                                        Button
                                    </a>
                                </div>
                            </div>

                            {{-- Icon Only --}}
                            <div class="cta-variant-card">
                                <div class="cta-variant-header">
                                    <span class="cta-variant-name">Icon Only</span>
                                    <span
                                        class="cta-variant-class">regular-icon</span>
                                </div>
                                <div
                                    class="cta-demo-surface cta-demo-surface--dark">
                                    <div
                                        class="d-inline-flex align-items-center rounded-3">
                                        <a
                                            href="#"
                                            class="d-flex align-items-center justify-content-center bg-none regular-icon cta-medium"
                                        >
                                            <img
                                                src="{{ asset('assets/images/2026/icons/btn-arrow-2.svg') }}"
                                                alt="Arrow Right"
                                            />
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="cta-spec-strip">
                                <div class="cta-spec-item">
                                    <span class="cta-spec-key">Padding</span>
                                    <span class="cta-spec-val">11px 30px</span>
                                </div>
                                <div class="cta-spec-item">
                                    <span class="cta-spec-key">Icon size</span>
                                    <span class="cta-spec-val">34 × 34</span>
                                </div>
                                <div class="cta-spec-item">
                                    <span class="cta-spec-key">Icon btn</span>
                                    <span class="cta-spec-val">40 × 40</span>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Large --}}
                <div class="col-lg-4">
                    <div class="cta-col-inner-right">
                        <div class="cta-size-col">

                            <div class="cta-size-header">
                                <p class="cta-size-label">Large</p>
                                <span class="cta-size-badge">LG</span>
                            </div>

                            {{-- Button + Icon --}}
                            <div class="cta-variant-card">
                                <div class="cta-variant-header">
                                    <span class="cta-variant-name">Button +
                                        Icon</span>
                                    <span
                                        class="cta-variant-class">large-btn-icon</span>
                                </div>
                                <div
                                    class="cta-demo-surface cta-demo-surface--light">
                                    <a
                                        href="#"
                                        class="d-inline-flex align-items-center text-white rounded-pill gap-2 large-btn-icon cta-large"
                                    >
                                        Button
                                        <img
                                            src="{{ asset('assets/images/2026/icons/arrow.svg') }}"
                                            alt="Arrow Right"
                                            class="icon"
                                        />
                                    </a>
                                </div>
                            </div>

                            {{-- Text Only --}}
                            <div class="cta-variant-card">
                                <div class="cta-variant-header">
                                    <span class="cta-variant-name">Text Only</span>
                                    <span
                                        class="cta-variant-class">large-btn</span>
                                </div>
                                <div
                                    class="cta-demo-surface cta-demo-surface--light">
                                    <a
                                        href=""
                                        class="d-inline-flex align-items-center text-white rounded-pill large-btn btn-professional cta-large"
                                    >
                                        Button
                                    </a>
                                </div>
                            </div>

                            {{-- Icon Only --}}
                            <div class="cta-variant-card">
                                <div class="cta-variant-header">
                                    <span class="cta-variant-name">Icon Only</span>
                                    <span
                                        class="cta-variant-class">large-icon</span>
                                </div>
                                <div
                                    class="cta-demo-surface cta-demo-surface--dark">
                                    <div
                                        class="d-inline-flex align-items-center rounded-3">
                                        <a
                                            href="#"
                                            class="d-flex align-items-center justify-content-center bg-none large-icon cta-large"
                                        >
                                            <img
                                                src="{{ asset('assets/images/2026/icons/btn-arrow-2.svg') }}"
                                                alt="Arrow Right"
                                            />
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="cta-spec-strip">
                                <div class="cta-spec-item">
                                    <span class="cta-spec-key">Padding</span>
                                    <span class="cta-spec-val">11px 30px</span>
                                </div>
                                <div class="cta-spec-item">
                                    <span class="cta-spec-key">Icon size</span>
                                    <span class="cta-spec-val">40 × 40</span>
                                </div>
                                <div class="cta-spec-item">
                                    <span class="cta-spec-key">Icon btn</span>
                                    <span class="cta-spec-val">50 × 50</span>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>

            {{-- ── Secondary CTA ── --}}
            <div class="cta-usage-wrap">
                <p class="cta-usage-heading">Secondary CTA</p>
                <div class="row g-4">
                    {{-- Small --}}
                    <div class="col-lg-4 col-md-6">
                        <div class="cta-variant-card h-100">
                            <div class="cta-variant-header">
                                <span class="cta-variant-name">Small</span>
                                <span
                                    class="cta-variant-class">small-btn secondary-btn</span>
                            </div>
                            <div
                                class="cta-demo-surface cta-demo-surface--dark">
                                <a
                                    href="#"
                                    class="d-inline-flex align-items-center rounded-pill small-btn btn-professional secondary-btn cta-small"
                                >
                                    Button
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- Regular --}}
                    <div class="col-lg-4 col-md-6">
                        <div class="cta-variant-card h-100">
                            <div class="cta-variant-header">
                                <span class="cta-variant-name">Regular</span>
                                <span
                                    class="cta-variant-class">regular-btn secondary-btn</span>
                            </div>
                            <div
                                class="cta-demo-surface cta-demo-surface--dark">
                                <a
                                    href="#"
                                    class="d-inline-flex align-items-center rounded-pill regular-btn btn-professional secondary-btn cta-medium"
                                >
                                    Button
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- Large --}}
                    <div class="col-lg-4 col-md-12">
                        <div class="cta-variant-card h-100">
                            <div class="cta-variant-header">
                                <span class="cta-variant-name">Large</span>
                                <span
                                    class="cta-variant-class">large-btn secondary-btn</span>
                            </div>
                            <div
                                class="cta-demo-surface cta-demo-surface--dark">
                                <a
                                    href="#"
                                    class="d-inline-flex align-items-center rounded-pill large-btn btn-professional secondary-btn cta-large"
                                >
                                    Button
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="cta-usage-list mt-4">
                    <div class="cta-usage-item">
                        <p class="cta-usage-text">Use
                            <code>secondary-btn</code> with the existing size
                            class when a white CTA is needed on dark, colored, or
                            image-backed sections. Example:
                            <code>regular-btn btn-professional secondary-btn cta-medium</code>.
                        </p>
                    </div>
                </div>
            </div>

            {{-- ── Usage Notes ── --}}
            <div class="cta-usage-wrap">
                <p class="cta-usage-heading">Usage Notes</p>
                <div class="cta-usage-list">
                    <div class="cta-usage-item">
                        <p class="cta-usage-text"><strong>btn-professional</strong>
                            adds the hover lift, shimmer, and orange border glow.
                            Pair it with any text-only button
                            (<code>small-btn</code>, <code>regular-btn</code>,
                            <code>large-btn</code>) and the matching type class
                            (<code>cta-small</code>, <code>cta-medium</code>,
                            <code>cta-large</code>).</p>
                    </div>

                </div>
            </div>

        </div>
    </div>


    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div>
                    <a
                        href=""
                        class="d-inline-flex align-items-center text-white rounded-pill regular-btn btn-professional cta-medium"
                    >
                        Button
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="spacing"></div>
@stop

@push('bottom_script')
@endpush
