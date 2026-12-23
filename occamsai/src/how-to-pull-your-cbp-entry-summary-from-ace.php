<?php $title = "Occams | Ai";
$meta = "ES-003 CBP ACE Export Guide: How to Pull Entry Summary Data";
$metakeyword = "Learn how to run an ES-003 CBP ACE export to pull entry summary tariff data and identify potential IEEPA tariff refund exposure.";
$logo = "./assets/images/occams-ai.svg";
include "header.php";
?>

<div class="head-space"></div>

<section class="sm:px-10 px-5 pt-12.5">
    <div class="container mx-auto pb-12.5">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-8">
                <h4 class="lg:text-[24px] md:text-xl sm:text-lg text-base font-semibold text-black mb-3 ">
                    ES-003 Export Guide: How to pull your CBP entry summary from ACE
                </h4>

                <p class="md:text-lg text-base mb-5">By Occams Ai | March 16, 2026 | Insights </p>

                <img src="./assets/blogs/blog-6.webp" alt="Blog Image 6" class="w-full h-auto rounded-xl">
            </div>

            <div class="lg:col-span-4">
                <?php include 'recent-blog.php'; ?>
            </div>
        </div>

        <div class="grid grid-cols-1 mt-10">
            <div>
                <h4 class="lg:text-[24px] md:text-xl sm:text-lg text-base font-semibold text-black pt-6 pb-2">
                    ES-003 Export Guide: How to pull your CBP entry summary from ACE
                </h4>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal'>
                    To evaluate whether your company paid IEEPA tariffs that may now be refundable, you first need one
                    key document: the Entry Summary Line Tariff Detail report, commonly called the ES-003.
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    The ES-003 report is generated through U.S. Customs and Border Protection’s Automated Commercial
                    Environment (ACE) Secure Data Portal. It provides entry-level tariff data, including HTS codes,
                    entry numbers, duty amounts, and values.
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    For importers analyzing the impact of the February 20, 2026, Supreme Court ruling on IEEPA tariffs,
                    the ES-003 is the fastest way to determine how much duty was paid and which entries may still be
                    within a refund filing window.
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    This guide explains how to run an ES-003 CBP ACE export step-by-step.
                </p>

                <h4 class="lg:text-[24px] md:text-xl sm:text-lg text-base font-semibold text-black pt-6 pb-2">
                    What does the ES-003 report show?
                </h4>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal'>
                    The ES-003 Entry Summary Line Tariff Detail report is a built-in ACE report that provides detailed
                    tariff information for each import entry line.
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    The report typically includes:
                </p>

                <ul class="list-disc pl-6">
                    <li
                        class='xl:text-[20px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-2'>
                        Entry summary number
                    </li>

                    <li
                        class='xl:text-[20px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-2'>
                        Entry data
                    </li>

                    <li
                        class='xl:text-[20px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-2'>
                        HTS tariff classification
                    </li>

                    <li
                        class='xl:text-[20px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-2'>
                        Chapter 99 supplemental tariff codes
                    </li>

                    <li
                        class='xl:text-[20px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-2'>
                        Entered value
                    </li>

                    <li
                        class='xl:text-[20px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-2'>
                        Duty amounts paid
                    </li>
                </ul>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    For IEEPA tariff analysis, the most important fields are the HTS codes and duty amounts.
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    IEEPA tariffs were recorded using Chapter 99 for supplemental tariff codes beginning with 9903.
                    Filtering those codes allows importers to isolate IEEPA tariff exposure quickly.
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    According to guidance from BDO and the International Compliance Professionals Association (ICPA),
                    the ES-003 is the correct ACE report to run when identifying IEEPA tariff payments.
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    Sources: BDO - IEEPA Tariff Refund FAQs, ICPA - ACE Answer Database
                </p>

                <h4 class="lg:text-[24px] md:text-xl sm:text-lg text-base font-semibold text-black pt-6 pb-2">
                    Before you run the ES-003 CBP ACE export
                </h4>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal'>
                    Before exporting your report, confirm two things.
                </p>

                <h4 class="lg:text-[24px] md:text-xl sm:text-lg text-base font-semibold text-black pt-6 pb-2">
                    1. You have an ACE portal account.
                </h4>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal'>
                    The report is generated through the ACE Secure Data Portal.
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    If you do not have an account, visit:
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    <a class="underline blog-link" href="https://ace.cbp.gov"
                        target="_blank">https://ace.cbp.dhs.gov</a>
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    CBP launched an automated importer account application in October 2025. The process typically takes
                    around 20 minutes to complete, although approval times may vary depending on demand.
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    Source: CBP - ACE Secure Data Portal
                </p>

                <h4 class="lg:text-[24px] md:text-xl sm:text-lg text-base font-semibold text-black pt-6 pb-2">
                    2. ACH Refund Enrollment is active.
                </h4>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal'>
                    As of February 6, 2026, CBP issues tariff refunds only through ACH electronic transfer.
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    Importers must complete the ACH Refund Authorization within ACE to receive refunds.
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    Without ACH enrollment, refunds cannot be processed.
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    Sources: CBP - ACH Refund Enrollment Federal Register - Electronic Refunds Interim Final Rule
                </p>

                <h4 class="lg:text-[24px] md:text-xl sm:text-lg text-base font-semibold text-black pt-6 pb-2">
                    Step-by-step: ES-003 CBP ACE export
                </h4>

                <h4 class="lg:text-[24px] md:text-xl sm:text-lg text-base font-semibold text-black">
                    Step 01- Log-in to ACE
                </h4>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    Go to:
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    <a class="underline blog-link" href="https://ace.cbp.gov"
                        target="_blank">https://ace.cbp.dhs.gov</a>
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    Sign in to the <span class="font-semibold">ACE Secure Data Portal.</span>
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    Once logged in, navigate to the <span class="font-semibold">Reports</span> section in the top menu.
                </p>

                <h4 class="lg:text-[24px] md:text-xl sm:text-lg text-base font-semibold text-black pt-6 pb-2">
                    Step 02- Locate the ES-003 report
                </h4>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal'>
                    Within the reports section, open the Entry Summary reports category.
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    Look for the report titled
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    ES-003: Entry Summary Line Tariff Details
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    This report generates entry-level tariff data, including HTS classifications and duty amounts.
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    CBP documentation confirms the report opens a prompt window for date parameters when launched.
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    Source: CBP CSMS #41530352
                </p>

                <h4 class="lg:text-[24px] md:text-xl sm:text-lg text-base font-semibold text-black pt-6 pb-2">
                    Step 03- Set the correct data range.
                </h4>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal'>
                    For IEEPA tariff analysis, use the following date parameters:
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    Start date: <span class="font-semibold">February 4,</span> 2025
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    End date: <span class="font-semibold">February 20, 2026</span>
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    These dates capture the full period during which IEEPA tariffs were imposed before the Supreme Court
                    ruling.
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    Importers who only paid tariffs under the later reciprocal tariff program could start from April 2,
                    2025, but using the earlier data to ensure all potentially affected entries are included.
                </p>

                <h4 class="lg:text-[24px] md:text-xl sm:text-lg text-base font-semibold text-black pt-6 pb-2">
                    Step 04- Run and export the report
                </h4>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal'>
                    After setting the data range,
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    Click <span class="font-semibold">Run</span> or <span class="font-semibold">Refresh.</span>
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    If the prompt window does not appear automatically, press:
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    <span class="font-semibold">CTRL + R</span>
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    <span class="font-semibold">This is</span> known as ACE behavior documentation in CBP guidance.
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    Once the report loads, export it using the CSV or Excel export option.
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    Save the file- this exported file is your <span class="font-semibold">ES-003 dataset</span>
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    Source: CBP CSMS #41530352
                </p>

                <h4 class="lg:text-[24px] md:text-xl sm:text-lg text-base font-semibold text-black pt-6 pb-2">
                    Step 05- Filter for IEEPA tariff codes
                </h4>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal'>
                    Open the export spreadsheet.
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    Locate the column labeled "HTS number" or tariff code.
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    Filter the column to show only codes beginning with:
                </p>

                <ul class="list-disc pl-6">
                    <li
                        class='xl:text-[20px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-2'>
                        <span class="font-semibold">9903.01.xx</span>
                    </li>

                    <li
                        class='xl:text-[20px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-2'>
                        <span class="font-semibold">9903.02.xx</span>
                    </li>
                </ul>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    These Chapter 99 codes correspond to <span class="font-semibold">IEEPA tariffs.</span>
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    Other tariff lines may represent:
                </p>

                <ul class="list-disc pl-6">
                    <li
                        class='xl:text-[20px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-2'>
                        Section 301 tariffs
                    </li>

                    <li
                        class='xl:text-[20px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-2'>
                        Section 232 tariffs
                    </li>

                    <li
                        class='xl:text-[20px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-2'>
                        Standard MFN duties
                    </li>
                </ul>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    Those tariffs were imposed under separate statutory authorities and are not affected by the Supreme
                    Court ruling on IEEPA tariffs.
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    For a full mapping of IEEPA HTS codes, refer to the CBP IEEPA FAQ.
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    Source: CBP - IEEPA FAQ
                </p>

                <h4 class="lg:text-[24px] md:text-xl sm:text-lg text-base font-semibold text-black pt-6 pb-2">
                    Step 06- Calculate total IEEPA duties paid.
                </h4>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal'>
                    After filtering the HTS column, add together the duty amount column for all rows containing 9903.01
                    or 9903.02 codes.
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    This total represents your company’s IEEPA tariff exposure.
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    It also determines:
                </p>

                <ul class="list-disc pl-6">
                    <li
                        class='xl:text-[20px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-2'>
                        Potential refund amounts
                    </li>

                    <li
                        class='xl:text-[20px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-2'>
                        Which entries should be prioritized
                    </li>

                    <li
                        class='xl:text-[20px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-2'>
                        Which entries remain within filing deadlines.
                    </li>
                </ul>

                <h4 class="lg:text-[24px] md:text-xl sm:text-lg text-base font-semibold text-black pt-6 pb-2">
                    Step 07- Record entry numbers and dates.
                </h4>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal'>
                    Each line in the ES-003 includes an entry summary number.
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    These identifiers are essential when preparing:
                </p>

                <ul class="list-disc pl-6">
                    <li
                        class='xl:text-[20px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-2'>
                        Post Summary Corrections (PSC)
                    </li>

                    <li
                        class='xl:text-[20px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-2'>
                        Protests
                    </li>

                    <li
                        class='xl:text-[20px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-2'>
                        Court filings at the Court of International Trade
                    </li>
                </ul>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    Keeping entry numbers and entry dates organized will make refund filing significantly faster.
                </p>

                <h4 class="lg:text-[24px] md:text-xl sm:text-lg text-base font-semibold text-black pt-6 pb-2">
                    If your customer broker manages ACE
                </h4>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal'>
                    Many importers rely on their customs broker to manage ACE filings.
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    If that applies to your company, ask your broker to run the report using the following instructions:
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    Run ES-003 Entry Summary Line Tariff Details
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    Date range:
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    February 4, 2025 - February 20, 2026
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    Filter HTS codes beginning with:
                </p>

                <ul class="list-disc pl-6">
                    <li
                        class='xl:text-[20px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-2'>
                        <span class="font-semibold">9903.01.xx</span>
                    </li>

                    <li
                        class='xl:text-[20px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-2'>
                        <span class="font-semibold">9903.02.xx</span>
                    </li>
                </ul>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    Ask them to provide the export, including:
                </p>

                <ul class="list-disc pl-6">
                    <li
                        class='xl:text-[20px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-2'>
                        Entry numbers
                    </li>

                    <li
                        class='xl:text-[20px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-2'>
                        Entry dates
                    </li>

                    <li
                        class='xl:text-[20px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-2'>
                        HTS codes
                    </li>

                    <li
                        class='xl:text-[20px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-2'>
                        Duty amounts
                    </li>

                    <li
                        class='xl:text-[20px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-2'>
                        Estimated liquidation dates
                    </li>
                </ul>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    Most brokers can generate this report <span class="font-semibold">in minutes.</span>
                </p>

                <h4 class="lg:text-[24px] md:text-xl sm:text-lg text-base font-semibold text-black pt-6 pb-2">
                    What to do with your ES-003
                </h4>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal'>
                    Once you have the ES-003 export, you have the data needed to analyze your potential refund claim.
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    You can:
                </p>

                <ul class="list-disc pl-6">
                    <li
                        class='xl:text-[20px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-2'>
                        Provide the report to your customs broker or trade attorney.
                    </li>

                    <li
                        class='xl:text-[20px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-2'>
                        Use it to prepare PSC or protest filings
                    </li>

                    <li
                        class='xl:text-[20px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-2'>
                        Identify entries approaching filing deadlines
                    </li>
                </ul>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    Or you can analyze the data immediately using the Occams tool.
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] font-medium mt-4'>
                    <a class="underline blog-link" href="https://occams.ai/ieepa-tariff-refund-calculator/"
                        target="_blank">https://occams.ai/ieepa-tariff-refund-calculator/</a>
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    Upload your ES-003 file, and the calculator will automatically identify:
                </p>

                <ul class="list-disc pl-6">
                    <li
                        class='xl:text-[20px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-2'>
                        Total IEEPA tariffs paid
                    </li>

                    <li
                        class='xl:text-[20px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-2'>
                        Entry-level refund potential
                    </li>

                    <li
                        class='xl:text-[20px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-2'>
                        Which entries remain within actionable filing windows
                    </li>
                </ul>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    Processing occurs directly in the browser, and files are not stored.
                </p>

                <h4 class="lg:text-[24px] md:text-xl sm:text-lg text-base font-semibold text-black pt-6 pb-2">
                    Final note
                </h4>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal'>
                    The ES-003 report is the starting point for any IEEPA tariff refund analysis. Without it, importers
                    cannot determine their exposure, identify relevant HTS codes, or confirm which entries remain within
                    filing deadlines.
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    As court rulings and CBP guidance continue to evolve following the Learning Resources v. Trump
                    decision, maintaining accurate entry-level data will remain essential.
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    This guide is based on official CBP publications, Federal Register notices, and published legal
                    analysis. It is provided for informational purposes only and does not constitute legal or tax
                    advice.
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] md:font-light font-normal mt-4'>
                    Importers should consult a licensed customs broker or trade attorney for guidance specific to their
                    situation.
                </p>

                <p class='xl:text-[22px] md:text-lg sm:text-base text-sm text-[#52525B] font-medium mt-4'>
                    Organizations assessing their potential exposure may find the IEEPA Tariff Refund Calculator a
                    useful starting point:
                    <a class="underline blog-link" href="https://occams.ai/ieepa-tariff-refund-calculator/"
                        target="_blank"> https://occams.ai/ieepa-tariff-refund-calculator/</a>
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