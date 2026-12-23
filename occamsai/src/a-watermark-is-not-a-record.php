<?php $title = "Occams | Ai";
$meta = "A Watermark Is Not a Record";
$metakeyword = "";
$logo = "./assets/images/occams-ai.svg";
include "header.php";
?>

<div class="head-space"></div>

<section class="sm:px-10 px-5 pt-12.5">
    <div class="container mx-auto pb-12.5">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-8">
                <h4 class="lg:text-[24px] md:text-xl sm:text-lg text-base font-semibold text-black mb-3 ">
                    A Watermark Is Not a Record
                </h4>

                <p class="md:text-lg text-base mb-5">By Occams Ai | August 21, 2026 | Insights </p>

                <img src="./assets/blogs/blog-13.webp" alt="A Watermark Is Not a Record"
                    class="w-full h-auto rounded-xl">
            </div>

            <div class="lg:col-span-4">
                <?php include 'recent-blog.php'; ?>
            </div>
        </div>

        <div class="grid grid-cols-1 mt-10 Blog_content">
            <div>

                <p
                    class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal italic mt-4'>
                    Anthropic just kept a promise it made three years ago. The promise was never the hard part.
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    Anthropic's Claude models now embed an invisible watermark in every response, plus signed C2PA
                    metadata on every file, with no way to turn either off. The company is framing this as leadership.
                    It is closer to follow-through. Anthropic <a
                        href="https://www.cnbc.com/2023/07/21/white-house-secures-voluntary-pledges-from-microsoft-google-on-ai.html"
                        target="_blank" rel="noopener noreferrer" class="underline blog-link">pledged to build exactly
                        this at the White House on July 21, 2023</a>, alongside six other companies making the identical
                    commitment the same afternoon. It <a
                        href="https://support.claude.com/en/articles/16266773-how-claude-marks-ai-generated-content"
                        target="_blank" rel="noopener noreferrer" class="underline blog-link">shipped 1,108 days
                        later</a>. <a
                        href="https://techcrunch.com/2026/08/11/anthropic-says-it-will-watermark-text-generated-by-its-ai-models/"
                        target="_blank" rel="noopener noreferrer" class="underline blog-link">TechCrunch</a> and <a
                        href="https://www.forbes.com/sites/anishasircar/2026/08/13/claude-will-now-leave-a-watermark-on-everything-it-writes-what-does-that-mean/"
                        target="_blank" rel="noopener noreferrer" class="underline blog-link">Forbes</a> covered the
                    announcement without checking either date.
                </p>

                <p
                    class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B]  italic mt-6'>
                   <b> One pledge, six clocks</b>
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    <a href="https://deepmind.google/blog/identifying-ai-generated-images-with-synthid/" target="_blank"
                        rel="noopener noreferrer" class="underline blog-link">Google had a working beta in 39 days</a>.
                    <a href="https://siliconangle.com/2024/02/07/openai-will-now-add-labels-ai-generated-images-following-meta/"
                        target="_blank" rel="noopener noreferrer" class="underline blog-link">Meta and OpenAI followed at
                        200</a>. <a
                        href="https://deepmind.google/blog/watermarking-ai-generated-text-and-video-with-synthid/"
                        target="_blank" rel="noopener noreferrer" class="underline blog-link">Google's own text
                        watermark, the direct ancestor of Claude's, landed at 298</a>. <a
                        href="https://openai.com/index/advancing-content-provenance/" target="_blank"
                        rel="noopener noreferrer" class="underline blog-link">OpenAI abandoned its separate approach and
                        adopted Google's method outright at 1,033</a>. Microsoft's watermark <a
                        href="https://mc.merill.net/message/RM547831" target="_blank" rel="noopener noreferrer"
                        class="underline blog-link">slipped twice past its original February target</a> before <a
                        href="https://learn.microsoft.com/en-us/microsoft-365/copilot/release-notes" target="_blank"
                        rel="noopener noreferrer" class="underline blog-link">its own release notes confirm a late-June
                        launch</a>, at just over 1,060. Anthropic shipped last, five weeks after Microsoft. The pledge
                    was identical. The clock was not.
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    The mechanism inside Claude's mark, Google's SynthID-Text, was <a
                        href="https://www.technologyreview.com/2024/10/23/1106105/google-deepmind-is-making-its-ai-text-watermark-open-source/"
                        target="_blank" rel="noopener noreferrer" class="underline blog-link">open-sourced through
                        Hugging Face in October 2024</a>, tested against twenty million live Gemini responses first. <a
                        href="https://en.wikipedia.org/wiki/Content_Authenticity_Initiative" target="_blank"
                        rel="noopener noreferrer" class="underline blog-link">C2PA, the provenance standard underneath
                        all of it, traces to Adobe's Content Authenticity Initiative, founded in November 2019</a>, four
                    years before the pledge that supposedly started this.
                </p>

                <p
                    class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B]  italic mt-6'>
                   <b> What the rule says it's for</b>
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    <a href="https://bluearrow.ai/article-50-ai-act-transparency/" target="_blank"
                        rel="noopener noreferrer" class="underline blog-link">Recital 133 of the AI Act lists logging
                        alongside watermarks, metadata, and cryptographic fingerprints</a>: one detection method among
                    several, not a separate record of judgment. The Act's actual accountability machinery, <a
                        href="https://bluearrow.ai/article-50-ai-act-transparency/" target="_blank"
                        rel="noopener noreferrer" class="underline blog-link">human oversight and record-keeping under
                        Articles 8 through 15</a>, applies only to systems classified high-risk under Article 6: hiring,
                    credit scoring, biometric identification. A chatbot sits outside that classification entirely. The
                    one place Article 50 gestures at human responsibility at all is a narrow carve-out: <a
                        href="https://ai-act-service-desk.ec.europa.eu/en/ai-act/article-50" target="_blank"
                        rel="noopener noreferrer" class="underline blog-link">a deployer publishing AI-generated text on
                        a matter of public interest is exempt if a named person holds editorial responsibility for
                        it</a>. The rule applies that distinction once, to one publishing scenario, and stops. It never
                    asks what the named person actually reviewed, or extends the question to the providers building the
                    systems in the first place. <a href="https://bluearrow.ai/article-50-ai-act-transparency/"
                        target="_blank" rel="noopener noreferrer" class="underline blog-link">The European Commission's
                        own guidance says as much: Article 50 compliance does not establish that a system is lawful
                        under the Act</a>.
                </p>

                <p
                    class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B]  italic mt-6'>
                   <b> Testing the asserted side</b>
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    <a href="https://support.claude.com/en/articles/16266773-how-claude-marks-ai-generated-content"
                        target="_blank" rel="noopener noreferrer" class="underline blog-link">Anthropic's own
                        documentation concedes the mark's limits</a>: light editing survives, a full rewrite does not,
                    and the tool cannot tell a passage Claude wrote from one it heavily revised. <a
                        href="https://arxiv.org/pdf/2506.22960" target="_blank" rel="noopener noreferrer"
                        class="underline blog-link">Paraphrase attacks</a> and a <a
                        href="https://arxiv.org/pdf/2410.13808" target="_blank" rel="noopener noreferrer"
                        class="underline blog-link">dedicated framework for stripping n-gram watermarks</a> both defeat
                    the signal outright, in published research, not theory. The signal is real. It is also easy to
                    remove.
                </p>

                <p
                    class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B]  italic mt-6'>
                   <b> Three systems, three approaches</b>
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    The divergence becomes clearer at the regulatory level. <a
                        href="https://www.caixinglobal.com/2025-09-03/china-enforces-ai-content-labeling-rules-to-curb-misuse-102358308.html"
                        target="_blank" rel="noopener noreferrer" class="underline blog-link">China's AI content-labeling
                        rules</a> took effect on September 1, 2025, through a single administrative framework covering
                    text, image, audio, and video. <a
                        href="https://siliconangle.com/2025/09/01/chinas-top-social-media-platforms-take-steps-comply-new-ai-content-labeling-rules/"
                        target="_blank" rel="noopener noreferrer" class="underline blog-link">WeChat and Douyin moved to
                        comply immediately.</a> The EU arrived at transparency through a different route. Article 50
                    sits inside the AI Act's broader risk-based structure, with the rules for AI-generated content
                    moving through <a
                        href="https://www.paulweiss.com/insights/client-memos/eu-finalises-transparency-rules-for-ai-generated-content"
                        target="_blank" rel="noopener noreferrer" class="underline blog-link">codes, guidance, and
                        implementation processes.</a>
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    The US has taken neither path. The <a
                        href="https://www.congress.gov/bill/119th-congress/senate-bill/4915/text" target="_blank"
                        rel="noopener noreferrer" class="underline blog-link">AI Labeling Act of 2026</a> remains in the
                    Senate, while California has moved separately. Its disclosure rules became operative on a timeline
                    tied to the EU's transparency requirements, although <a
                        href="https://www.morganlewis.com/pubs/2026/08/new-california-ai-disclosure-rules-become-operative"
                        target="_blank" rel="noopener noreferrer" class="underline blog-link">the state's framework
                        takes a narrower approach to the types of content it covers</a>, following <a
                        href="https://www.troutmanprivacy.com/2025/10/california-ai-transparency-act-amendments-signed-into-law/"
                        target="_blank" rel="noopener noreferrer" class="underline blog-link">amendments signed into law
                        in 2025.</a>
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    The difference is not simply speed. China can impose a technical requirement through administrative
                    authority. The EU embeds transparency obligations within a comprehensive, rights-based and
                    risk-tiered framework. The US remains divided between federal proposals and state-level
                    legislation. Three legal systems. Three different routes to the same question: how should people
                    know when AI was involved?
                </p>

                <p
                    class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B]  italic mt-6'>
                   <b> Provenance is not accountability</b>
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    <a href="https://mlq.ai/news/google-expands-synthid-and-confirms-openai-nvidia-and-others-as-watermarking-partners/"
                        target="_blank" rel="noopener noreferrer" class="underline blog-link">The industry has now
                        watermarked over 100 billion pieces of content</a>. Every one of those marks answers the same
                    question: was a machine involved. None of them answers what the machine decided, on what basis, or
                    who checked it before it went out. That second question doesn't have a pledge behind it, a coalition
                    working on it, or a deadline attached to it. It's the one that actually determines whether an
                    organization can stand behind AI-assisted work when someone asks it to.
                </p>

                <p
                    class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal italic mt-6'>
                    For a business using AI at scale, the harder question begins after the output exists. What was the
                    system asked to do? What did it produce? What was changed? Who reviewed it? Who approved it? Those
                    are the questions a watermark cannot answer. They require a record around the use of AI itself: the
                    instructions, the review, the changes, the decision, and the person who ultimately stood behind the
                    result. That is the gap Occams' AI Integration practice is built to address. We help businesses put
                    AI into real workflows with the review, controls, and documentation needed to know not only that AI
                    was used, but what happened between generation and release.
                </p>

            </div>
        </div>
    </div>
</section>

<div class="spacing"></div>

<?php
include 'footer.php';
?>

<style>
    .hero-background {
        background-image: url('./assets/images/blogs-page-banner.svg');
        background-size: cover;
        background-repeat: no-repeat;
    }

    .spacing {
        padding: 50px 0px;
    }

    .head-space {
        padding: 60px 0px 50px 0px;
    }
</style>
