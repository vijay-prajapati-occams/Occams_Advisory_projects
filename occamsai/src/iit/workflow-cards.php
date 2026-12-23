<section class="sm:px-10 px-5">
    <style>
        .workflow-cards-slider:not(.slick-initialized) {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 2rem;
        }

        .workflow-cards-slider:not(.slick-initialized)>*:nth-child(n + 4) {
            display: none;
        }

        .workflow-cards-slider .slick-list {
            margin: 0 -12px;
        }

        .workflow-card-slide {
            display: flex !important;
            height: inherit !important;
            /* padding: 0 12px; */
        }

        .workflow-card-slide>div {
            display: flex;
            flex-direction: column;
            height: 100%;
            width: 100%;
        }

        /* .workflow-cards-slider .slick-track {
            display: flex !important;
        }

        .workflow-cards-slider .slick-slide {
            height: inherit !important;
        }

        .workflow-cards-slider .slick-slide>div {
            height: 100%;
        } */

        .workflow-card-panel {
            flex: 1 1 auto;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .workflow-card-footer {
            margin-top: auto;
        }

        .workflow-card-copy {
            overflow: hidden;
            transition: max-height 0.3s ease;
        }

        .workflow-card-copy p {
            margin-top: 0 !important;
        }

        .workflow-card-copy p+p {
            margin-top: 0.75rem !important;
        }

        .workflow-card-copy.is-expanded {
            max-height: none !important;
        }

        .workflow-card-toggle {
            margin-top: 1rem;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            border: 0;
            background: transparent;
            padding: 0;
            color: #0788be;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
        }

        .workflow-card-toggle:hover {
            color: #f06b25;
        }

        .workflow-card-toggle[hidden] {
            display: none;
        }

        .workflow-card-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            align-content: flex-start;
            min-height: 7.3rem;
            margin-top: 1.5rem;
        }

        .workflow-card-tag {
            max-width: 100%;
            white-space: normal;
            line-height: 1.25;
            text-align: center;
        }

        .workflow-card-qr {
            margin-top: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            aspect-ratio: 1 / 1;
            /* overflow: hidden; */
        }

        .workflow-card-qr img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            object-position: center;
            display: block;
            border-radius: 27px;
        }

        .workflow-cards-slider .slick-dots {
            bottom: -50px;
        }

        .workflow-cards-slider .slick-dots li button:before {
            content: "";
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: #F9F9F9;
            border: 1px solid #DBDBDB;
            opacity: 1;
        }

        .workflow-cards-slider .slick-dots li.slick-active button:before {
            background: linear-gradient(124.07deg, #EF6A24 19.79%, #F99D3C 88.53%);
            opacity: 1;
            border: none;
        }

        .workflow-cards-slider .slick-prev,
        .workflow-cards-slider .slick-next {
            z-index: 2;
            top: 46%;
            bottom: auto;
            width: 54px;
            height: 54px;
            border: 1px solid rgba(255, 255, 255, 0.65);
            border-radius: 9999px;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.82) 0%, rgba(255, 245, 240, 0.72) 100%);
            box-shadow:
                0 14px 30px rgba(17, 24, 39, 0.14),
                inset 0 1px 0 rgba(255, 255, 255, 0.95),
                inset 0 -6px 12px rgba(240, 107, 37, 0.08);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            opacity: 0.72;
            transform: translateY(-50%);
            transition: transform 0.25s ease, opacity 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
        }

        .workflow-cards-slider .slick-prev:before,
        .workflow-cards-slider .slick-next:before {
            color: #f06b25;
            font-size: 22px;
            /* line-height: 1; */
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 4.5px;
            opacity: 1;
        }

        .workflow-cards-slider .slick-prev:hover,
        .workflow-cards-slider .slick-next:hover {
            opacity: 1;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.96) 0%, rgba(255, 241, 234, 0.92) 100%);
            box-shadow:
                0 18px 38px rgba(17, 24, 39, 0.18),
                inset 0 1px 0 rgba(255, 255, 255, 1),
                inset 0 -8px 14px rgba(240, 107, 37, 0.12);
            transform: translateY(-50%) scale(1.04);
        }

        .workflow-cards-slider .slick-prev {
            left: -20px;
        }

        .workflow-cards-slider .slick-next {
            right: -20px;
            left: auto;
        }

        .workflow-cards-slider .slick-prev.slick-disabled,
        .workflow-cards-slider .slick-next.slick-disabled {
            opacity: 0.28;
            pointer-events: none;
            cursor: not-allowed;
        }

        .workflow-cards-slider .slick-prev.slick-disabled,
        .workflow-cards-slider .slick-next.slick-disabled {
            opacity: 0;
            pointer-events: none;
        }

        .workflow-card-copy {
            display: -webkit-box;
            line-clamp: 4;
            -webkit-line-clamp: 4;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .workflow-card-copy.is-expanded {
            line-clamp: unset;
            -webkit-line-clamp: unset;
        }

        @media (max-width: 1279px) {
            .workflow-cards-slider:not(.slick-initialized) {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .workflow-cards-slider:not(.slick-initialized)>*:nth-child(n + 3) {
                display: none;
            }
        }

        @media (max-width: 767px) {
            .workflow-cards-slider:not(.slick-initialized) {
                grid-template-columns: minmax(0, 1fr);
            }

            .workflow-cards-slider:not(.slick-initialized)>*:nth-child(n + 2) {
                display: none;
            }

            .workflow-card-tags {
                min-height: auto;
            }

            .workflow-cards-slider .slick-prev,
            .workflow-cards-slider .slick-next {
                width: 48px;
                height: 48px;
            }

            .workflow-cards-slider .slick-prev {
                left: -8px;
            }

            .workflow-cards-slider .slick-next {
                right: -8px;
            }

            .workflow-card-qr img {
                border-radius: 20px;
            }
        }
    </style>

    <div class='container mx-auto'>
        <div class="flex flex-col justify-center items-center">
            <p class="rounded-full text-sm py-2.5 inline-flex items-center px-5 w-max gap-3 font-medium
                justify-center text-[#F06B21] bg-white border border-[#F06B21]">
                <img src='../assets/icons/diamond_gradient.svg' class='w-max h-5.5' alt='Diamond Gradient'>
                Live at IIT2026 · Booth Demo
            </p>

            <h1 class="lg:text-4xl sm:text-3xl text-2xl font-bold text-black mt-4 text-center">
                Pick a Workflow. Watch It Run Live.
            </h1>

            <div class="mt-5">
                <a href="https://calendly.com/d/cyjr-w9v-gsn/occams-ai-workflow-automation-strategy-call-iit2026"
                    target="_blank" class="py-3 px-7 text-white text-base font-medium 
                        rounded-[5px] transition-transform bg-[#F06B25] shadow-primary duration-300 hover:scale-[1.05]
                        flex items-center gap-2.5 mt-6 justify-center">
                    Book a strategy call
                    <i class="fa-solid fa-chevron-right text-white text-xs"></i>
                </a>
            </div>
        </div>

        <div class="workflow-cards-slider pt-12.5">
            <div class="workflow-card-slide">
                <div class="flex flex-col">
                    <div class="workflow-card-panel h-full rounded-2xl border border-[#F36B21] lg:p-8 p-6 flex 
                        flex-col justify-between">
                        <div>
                            <div class="flex h-16 w-16 items-center justify-center rounded-md linear-background
                                shadow-primary shrink-0 lg:mb-8 mb-6">
                                <img src='../assets/iit/outcome-focused.svg' alt='Lead Warm-Up'>
                            </div>

                            <h4 class='lg:text-[24px] md:text-xl text-lg text-black font-bold'>
                                Lead Warm-Up
                            </h4>

                            <div class="workflow-card-copy mt-1">
                                <p class="mt-1 lg:text-lg text-base lg:leading-7.5 text-[#474747]">
                                    Are your leads going cold before you even get back to them? Clients don’t wait; they
                                    choose whoever responds first.
                                </p>

                                <p class="mt-3 lg:text-lg text-base lg:leading-7.5 text-[#474747]">
                                    Research cited by Harvard Business Review found that companies that contact leads
                                    within an hour are nearly seven times more likely to qualify them than those that wait longer.
                                </p>

                                <p class="mt-3 lg:text-lg text-base lg:leading-7.5 text-[#474747]">
                                    Occams AI responds instantly. Every lead gets a personalized SMS, email, and
                                    voicemail within 60 seconds, so you’re in the conversation before anyone else shows up.
                                </p>
                            </div>

                            <button type="button" class="workflow-card-toggle" hidden aria-expanded="false">
                                Read more
                            </button>
                        </div>

                        <div class="workflow-card-footer">
                            <div class="workflow-card-tags">
                                <p class="workflow-card-tag rounded-full text-sm inline-flex items-center w-max font-medium
                                    px-5 py-2 text-[#474747] bg-[#F9F9F9] border border-[#DBDBDB]">
                                    Instant Response
                                </p>

                                <p class="workflow-card-tag rounded-full text-sm inline-flex items-center w-max font-medium
                                    px-5 py-2 text-[#474747] bg-[#F9F9F9] border border-[#DBDBDB]">
                                    Lead Context
                                </p>

                                <p class="workflow-card-tag rounded-full text-sm inline-flex items-center w-max font-medium
                                    px-5 py-2 text-[#474747] bg-[#F9F9F9] border border-[#DBDBDB]">
                                    Smart Outreach
                                </p>
                            </div>

                            <a href="leads-warm-up" target="_blank" class="py-3 px-7 text-white text-base font-medium 
                                transition-transform bg-[#F06B25] shadow-primary duration-300 hover:scale-[1.05]
                                flex items-center gap-2.5 mt-6 justify-center rounded-[5px]">
                                Try this workflow
                                <i class="fa-solid fa-chevron-right text-white text-xs"></i>
                            </a>
                        </div>
                    </div>

                    <div class="workflow-card-qr bg-[linear-gradient(180deg,#0788be26_0%,#f36b2126_100%)] lg:mt-9 mt-6 
                        md:p-8 p-6 w-auto mx-auto rounded-3xl">
                        <img src='../assets/iit/leads-warm-up-code.webp' alt='Leads Warm Up Code'>
                    </div>
                </div>
            </div>

            <div class="workflow-card-slide">
                <div class="flex flex-col">
                    <div class="workflow-card-panel h-full rounded-2xl border border-[#0788BE] lg:p-8 p-6 flex 
                        flex-col justify-between">
                        <div>
                            <div class="flex h-16 w-16 items-center justify-center rounded-md linear-background-secondary
                                shadow-primary shrink-0 lg:mb-8 mb-6">
                                <img src='../assets/iit/ar-automation.svg' alt='AR Automation'>
                            </div>

                            <h4 class='lg:text-[24px] md:text-xl text-lg text-black font-bold'>
                                AR Automation
                            </h4>

                            <div class="workflow-card-copy mt-1">
                                <p class="mt-1 lg:text-lg text-base lg:leading-7.5 text-[#474747]">
                                    Are your invoices piling up while payments keep getting delayed?
                                </p>

                                <p class="mt-3 lg:text-lg text-base lg:leading-7.5 text-[#474747]">
                                    Without consistent follow-up, they just sit there.
                                </p>

                                <p class="mt-3 lg:text-lg text-base lg:leading-7.5 text-[#474747]">
                                    Atradius' research shows that late payments affect nearly a third of invoices
                                    globally, driven largely by inconsistent follow-ups.
                                </p>

                                <p class="mt-3 lg:text-lg text-base lg:leading-7.5 text-[#474747]">
                                    Occams AI follows up regularly. Reminders go out at 30, 60, and 90 days. Late fees
                                    apply automatically, exactly as agreed.
                                </p>

                                <p class="mt-3 lg:text-lg text-base lg:leading-7.5 text-[#474747]">
                                    Payments start coming in without you chasing them.
                                </p>
                            </div>

                            <button type="button" class="workflow-card-toggle" hidden aria-expanded="false">
                                Read more
                            </button>
                        </div>

                        <div class="workflow-card-footer">
                            <div class="workflow-card-tags">
                                <p class="workflow-card-tag rounded-full text-sm inline-flex items-center w-max font-medium
                                    px-5 py-2 text-[#474747] bg-[#F9F9F9] border border-[#DBDBDB]">
                                    Invoice Tracking
                                </p>

                                <p class="workflow-card-tag rounded-full text-sm inline-flex items-center w-max font-medium
                                    px-5 py-2 text-[#474747] bg-[#F9F9F9] border border-[#DBDBDB]">
                                    Auto Reminders
                                </p>

                                <p class="workflow-card-tag rounded-full text-sm inline-flex items-center w-max font-medium
                                    px-5 py-2 text-[#474747] bg-[#F9F9F9] border border-[#DBDBDB]">
                                    Late-Fee Enforcement
                                </p>
                            </div>

                            <a href="ar-automation" target="_blank" class="py-3 px-7 text-white text-base font-medium 
                                transition-transform bg-[#0788BE] shadow-secondary duration-300 hover:scale-[1.05]
                                rounded-[5px] flex items-center gap-2.5 mt-6 justify-center">
                                Try this workflow
                                <i class="fa-solid fa-chevron-right text-white text-xs"></i>
                            </a>
                        </div>
                    </div>

                    <div class="workflow-card-qr bg-[linear-gradient(180deg,#0788be26_0%,#f36b2126_100%)] lg:mt-9 mt-6 
                        md:p-8 p-6 w-auto mx-auto rounded-3xl">
                        <img src='../assets/iit/ar-automation-code.webp' alt='AR Automation Code'>
                    </div>
                </div>
            </div>

            <div class="workflow-card-slide">
                <div class="flex flex-col">
                    <div class="workflow-card-panel h-full rounded-2xl border border-[#F36B21] lg:p-8 p-6 flex 
                        flex-col justify-between">
                        <div>
                            <div class="flex h-16 w-16 items-center justify-center rounded-md linear-background
                                shadow-primary shrink-0 lg:mb-8 mb-6">
                                <img src='../assets/iit/collaborative-approach.svg' alt='Retaining Clients'>
                            </div>

                            <h4 class='lg:text-[24px] md:text-xl text-lg text-black font-bold'>
                                Retaining Clients
                            </h4>

                            <div class="workflow-card-copy mt-1">
                                <p class="mt-1 lg:text-lg text-base lg:leading-7.5 text-[#474747]">
                                    Are missed calls quietly turning into lost business?
                                </p>

                                <p class="mt-3 lg:text-lg text-base lg:leading-7.5 text-[#474747]">
                                    Without an immediate response, clients start to drift.
                                </p>

                                <p class="mt-3 lg:text-lg text-base lg:leading-7.5 text-[#474747]">
                                    Research from Ofcom shows that customers expect quick responses and often switch
                                    providers when they can’t reach a business at the moment.
                                </p>

                                <p class="mt-3 lg:text-lg text-base lg:leading-7.5 text-[#474747]">
                                    Occams AI engages instantly.
                                </p>

                                <p class="mt-3 lg:text-lg text-base lg:leading-7.5 text-[#474747]">
                                    Within minutes, the client gets a personalized message with a clear next step. The
                                    team gets notified with full context.
                                </p>

                                <p class="mt-3 lg:text-lg text-base lg:leading-7.5 text-[#474747]">
                                    Follow-ups trigger automatically until the conversation is picked up. The call was
                                    missed. Payments, relationships, and trust don’t have to be.
                                </p>
                            </div>

                            <button type="button" class="workflow-card-toggle" hidden aria-expanded="false">
                                Read more
                            </button>
                        </div>

                        <div class="workflow-card-footer">
                            <div class="workflow-card-tags">
                                <p class="workflow-card-tag rounded-full text-sm inline-flex items-center w-max font-medium
                                    px-5 py-2 text-[#474747] bg-[#F9F9F9] border border-[#DBDBDB]">
                                    Missed Call
                                </p>

                                <p class="workflow-card-tag rounded-full text-sm inline-flex items-center w-max font-medium
                                    px-5 py-2 text-[#474747] bg-[#F9F9F9] border border-[#DBDBDB]">
                                    Auto-Reply SMS
                                </p>

                                <p class="workflow-card-tag rounded-full text-sm inline-flex items-center w-max font-medium
                                    px-5 py-2 text-[#474747] bg-[#F9F9F9] border border-[#DBDBDB]">
                                    Churn Prevention
                                </p>
                            </div>

                            <a href="retaining-clients" target="_blank" class="py-3 px-7 text-white text-base font-medium 
                                transition-transform bg-[#F06B25] shadow-primary duration-300 hover:scale-[1.05]
                                rounded-[5px] flex items-center gap-2.5 mt-6 justify-center">
                                Try this workflow
                                <i class="fa-solid fa-chevron-right text-white text-xs"></i>
                            </a>
                        </div>
                    </div>

                    <div class="workflow-card-qr bg-[linear-gradient(180deg,#0788be26_0%,#f36b2126_100%)] lg:mt-9 mt-6 
                        md:p-8 p-6 w-auto mx-auto rounded-3xl">
                        <img src='../assets/iit/retaining-clients-code.webp' alt='Retaining Clients Code'>
                    </div>
                </div>
            </div>

            <div class="workflow-card-slide">
                <div class="flex flex-col">
                    <div class="workflow-card-panel h-full rounded-2xl border border-[#0788BE] lg:p-8 p-6 flex 
                        flex-col justify-between">
                        <div>
                            <div class="flex h-16 w-16 items-center justify-center rounded-md linear-background-secondary
                                shadow-primary shrink-0 lg:mb-8 mb-6">
                                <img src='../assets/iit/ar-automation.svg' alt='AR Automation'>
                            </div>

                            <h4 class='lg:text-[24px] md:text-xl text-lg text-black font-bold'>
                                Document Chase Automation
                            </h4>

                            <div class="workflow-card-copy mt-1">
                                <p class="mt-1 lg:text-lg text-base lg:leading-7.5 text-[#474747]">
                                    Are you still sending "just following up" emails for documents that were due last
                                    week?
                                </p>

                                <p class="mt-3 lg:text-lg text-base lg:leading-7.5 text-[#474747]">
                                    Chasing clients for contracts, KYC forms, or onboarding paperwork manually is a
                                    full-time job nobody signed up for. One slip in the follow-up and the deal stalls —
                                    or the compliance window closes.
                                </p>

                                <p class="mt-3 lg:text-lg text-base lg:leading-7.5 text-[#474747]">
                                    Research from DocuSign found that incomplete document collection is one of the top
                                    reasons service deals take 2–3x longer to close than they should.
                                </p>

                                <p class="mt-3 lg:text-lg text-base lg:leading-7.5 text-[#474747]">
                                    The moment a document is requested, automated reminders go out at set intervals —
                                    escalating in tone, stopping the second the doc lands. No manual tracking, no
                                    awkward nudges.
                                </p>

                                <p class="mt-3 lg:text-lg text-base lg:leading-7.5 text-[#474747]">
                                    You get the paperwork. The relationship stays intact.
                                </p>
                            </div>

                            <button type="button" class="workflow-card-toggle" hidden aria-expanded="false">
                                Read more
                            </button>
                        </div>

                        <div class="workflow-card-footer">
                            <div class="workflow-card-tags">
                                <p class="workflow-card-tag rounded-full text-sm inline-flex items-center w-max font-medium
                                    px-5 py-2 text-[#474747] bg-[#F9F9F9] border border-[#DBDBDB]">
                                    Auto-Reminders
                                </p>

                                <p class="workflow-card-tag rounded-full text-sm inline-flex items-center w-max font-medium
                                    px-5 py-2 text-[#474747] bg-[#F9F9F9] border border-[#DBDBDB]">
                                    Escalation Logic
                                </p>

                                <p class="workflow-card-tag rounded-full text-sm inline-flex items-center w-max font-medium
                                    px-5 py-2 text-[#474747] bg-[#F9F9F9] border border-[#DBDBDB]">
                                    Completion Tracking
                                </p>
                            </div>

                            <a href="document-chase-automation" target="_blank" class="py-3 px-7 text-white text-base font-medium 
                                transition-transform bg-[#0788BE] shadow-secondary duration-300 hover:scale-[1.05]
                                rounded-[5px] flex items-center gap-2.5 mt-6 justify-center">
                                Try this workflow
                                <i class="fa-solid fa-chevron-right text-white text-xs"></i>
                            </a>
                        </div>
                    </div>

                    <div class="workflow-card-qr bg-[linear-gradient(180deg,#0788be26_0%,#f36b2126_100%)] lg:mt-9 mt-6 
                        md:p-8 p-6 w-auto mx-auto rounded-3xl">
                        <img src='../assets/iit/document_chase-automation.png' alt='AR Automation Code'>
                    </div>
                </div>
            </div>

            <div class="workflow-card-slide">
                <div class="flex flex-col">
                    <div class="workflow-card-panel h-full rounded-2xl border border-[#F36B21] lg:p-8 p-6 flex 
                        flex-col justify-between">
                        <div>
                            <div class="flex h-16 w-16 items-center justify-center rounded-md linear-background
                                shadow-primary shrink-0 lg:mb-8 mb-6">
                                <img src="../assets/iit/outcome-focused.svg" alt="Document Organizer">
                            </div>

                            <h4 class='lg:text-[24px] md:text-xl text-lg text-black font-bold'>
                                Document Organizer
                            </h4>

                            <div class="workflow-card-copy mt-1">
                                <p class="mt-1 lg:text-lg text-base lg:leading-7.5 text-[#474747]">
                                    Does every document collection process end with someone on your team opening files
                                    one by one just to figure out what came in?
                                </p>

                                <p class="mt-3 lg:text-lg text-base lg:leading-7.5 text-[#474747]">
                                    Whether it's a new client submitting their paperwork, a vendor sending compliance
                                    docs, or an employee completing onboarding — someone has to read through every file
                                    before the actual work can start. The sorting is the bottleneck, not the process
                                    itself.
                                </p>

                                <p class="mt-3 lg:text-lg text-base lg:leading-7.5 text-[#474747]">
                                    A study by McKinsey found that knowledge workers spend nearly 20% of their time just
                                    locating and categorising information — work that creates no output on its own.
                                </p>

                                <p class="mt-3 lg:text-lg text-base lg:leading-7.5 text-[#474747]">
                                    Each document in an incoming batch gets identified automatically — agreements, ID
                                    proofs, tax forms, invoices — and placed into the right folder before anyone on the
                                    team touches it. What arrives as a pile leaves as a clean, labelled structure.
                                </p>

                                <p class="mt-3 lg:text-lg text-base lg:leading-7.5 text-[#474747]">
                                    The team opens one folder. Everything is already where it needs to be.
                                </p>
                            </div>

                            <button type="button" class="workflow-card-toggle" hidden aria-expanded="false">
                                Read more
                            </button>
                        </div>

                        <div class="workflow-card-footer">
                            <div class="workflow-card-tags">
                                <p class="workflow-card-tag rounded-full text-sm inline-flex items-center w-max font-medium
                                    px-5 py-2 text-[#474747] bg-[#F9F9F9] border border-[#DBDBDB]">
                                    Bulk Document Intake
                                </p>

                                <p class="workflow-card-tag rounded-full text-sm inline-flex items-center w-max font-medium
                                    px-5 py-2 text-[#474747] bg-[#F9F9F9] border border-[#DBDBDB]">
                                    Auto-Classification
                                </p>

                                <p class="workflow-card-tag rounded-full text-sm inline-flex items-center w-max font-medium
                                    px-5 py-2 text-[#474747] bg-[#F9F9F9] border border-[#DBDBDB]">
                                    Structured Folder Output
                                </p>
                            </div>

                            <a href="document-organizer" target="_blank" class="py-3 px-7 text-white text-base font-medium 
                                transition-transform bg-[#F06B25] shadow-primary duration-300 hover:scale-[1.05]
                                rounded-[5px] flex items-center gap-2.5 mt-6 justify-center">
                                Try this workflow
                                <i class="fa-solid fa-chevron-right text-white text-xs"></i>
                            </a>
                        </div>
                    </div>

                    <div class="workflow-card-qr bg-[linear-gradient(180deg,#0788be26_0%,#f36b2126_100%)] lg:mt-9 mt-6 
                        md:p-8 p-6 w-auto mx-auto rounded-3xl">
                        <img src='../assets/iit/document-organiser.png' alt='AR Automation Code'>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            function initToggle(copy) {
                var btn = copy.parentElement.querySelector('.workflow-card-toggle');
                if (!btn) return;

                function check() {
                    if (copy.classList.contains('is-expanded')) return;
                    if (copy.scrollHeight > copy.clientHeight + 2) {
                        btn.removeAttribute('hidden');
                    } else {
                        btn.setAttribute('hidden', '');
                    }
                }

                btn.addEventListener('click', function () {
                    var isExpanding = !copy.classList.contains('is-expanded');

                    // Collapse all other cards first
                    document.querySelectorAll('.workflow-card-copy.is-expanded').forEach(function (other) {
                        if (other === copy) return;
                        other.classList.remove('is-expanded');
                        var otherBtn = other.parentElement.querySelector('.workflow-card-toggle');
                        if (otherBtn) {
                            otherBtn.setAttribute('aria-expanded', 'false');
                            otherBtn.textContent = 'Read more';
                        }
                    });

                    copy.classList.toggle('is-expanded', isExpanding);
                    btn.setAttribute('aria-expanded', isExpanding);
                    btn.textContent = isExpanding ? 'Read less' : 'Read more';
                    if (!isExpanding) check();
                });

                check();
            }

            function init() {
                document.querySelectorAll('.workflow-card-copy').forEach(initToggle);
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', init);
            } else {
                init();
            }

            window.addEventListener('resize', function () {
                document.querySelectorAll('.workflow-card-copy').forEach(function (copy) {
                    var btn = copy.parentElement.querySelector('.workflow-card-toggle');
                    if (!btn || copy.classList.contains('is-expanded')) return;
                    if (copy.scrollHeight > copy.clientHeight + 2) {
                        btn.removeAttribute('hidden');
                    } else {
                        btn.setAttribute('hidden', '');
                    }
                });
            });
        })();
    </script>
</section>