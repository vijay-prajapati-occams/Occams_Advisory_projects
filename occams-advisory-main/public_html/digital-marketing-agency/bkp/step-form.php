<?php
$title = "Occams Digital";
include "header.php";
?>

<div class="container mx-auto px-4 step-form-main-box">
    <div class="grid">
        <form id="multiStepForm" class="w-full rounded-sm shadow-lg overflow-hidden">

            <div class="flex items-center justify-center space-x-1  md:space-x-6 mb-8" id="stepIndicator">
                <div class="flex items-center space-x-2 step">
                    <div
                        class="progress-circle w-8 h-8 flex items-center justify-center rounded-full text-white font-bold bg-[var(--primary)] step-icon">
                        1</div>
                    <span class="text-white font-semibold">Digital Cart</span>
                </div>
                <div class="w-8 h-[2px] bg-[var(--primary)]"></div>

                <div class="flex items-center space-x-2 step">
                    <div
                        class="progress-circle w-8 h-8 flex items-center justify-center rounded-full text-white font-bold bg-gray-400 step-icon">
                        2</div>
                    <span class="text-gray-400 font-semibold">Service Agreement</span>
                </div>
                <div class="w-8 h-[2px] bg-[var(--primary)]"></div>

                <div class="flex items-center space-x-2 step">
                    <div
                        class="progress-circle w-8 h-8 flex items-center justify-center rounded-full text-white font-bold bg-gray-400 step-icon">
                        3</div>
                    <span class="text-gray-400 font-semibold">Payment Gateway</span>
                </div>
            </div>


            <!-- ———— STEP 1 ———— -->
            <fieldset data-step="0" class="">

                <div id="addonsPopup" class=" my-[25px]">
                    <div class="rounded-[1.875rem]" tabindex="0">

                        <div class="container mx-auto py-[20px]">
                            <div class="grid">
                                <div>
                                    <h2 class="heading_2 text-[var(--primary)]">Digital Cart</h2>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 lg:grid-cols-4 price-popup gap-0  gap-y-[30px]  md:gap-y-[0px] md:gap-6"
                            id="popup">

                            <div class="col-span-3 addons-menu-css">

                                <div class="mb-[50px]">
                                    <h2 class="heading_2 text-[var(--primary)] mb-4 ">Essential Plan</h2>
                                    <p class="mb-6">
                                        <span class="heading_2 total-monthly-plan">$3,499/mo</span>
                                        <span class="page-nav text-[#747474] total-addon-service">($3,499 + 0
                                            Add-ons)</span>
                                    </p>
                                    <h3 class="page-nav">Everything you need to get started - powerful,
                                        predictable, professional.</h3>
                                </div>

                                <div class="flex items-center justify-between py-4 border-t border-[#676767]">
                                    <div>
                                        <h1 class="heading_4 text-[var(--primary)]">Smart Add-ons</h1>
                                    </div>
                                    <div class="flex space-x-8 text-sm font-medium text-gray-600 pr-[51px]">
                                        <div>Qty</div>
                                        <div>$</div>
                                    </div>
                                </div>

                                <!-- first add-ons     -->
                                <div
                                    class="addon-item flex items-center justify-between  rounded-[2.1875rem] border border-[#676767] p-[10px] cursor-pointer">

                                    <div class="flex gap-4 justify-center items-center">
                                        <div>
                                            <img class="default-icon" src="./assets/image/check_dark.svg" alt="check">
                                            <img class="selected-icon hidden" src="./assets/image/check.svg"
                                                alt="check">
                                        </div>
                                        <div>
                                            <h1 class="body-text-1">Reputation Management Tool</h1>
                                        </div>
                                    </div>


                                    <div class="flex space-x-8 text-sm font-medium">
                                        <div></div>
                                        <div>$50/mo</div>
                                    </div>
                                </div>

                                <!-- 2nd add-ons  -->

                                <div
                                    class="addon-item flex items-center justify-between  rounded-[2.1875rem] border border-[#676767] p-[10px] mt-4 cursor-pointer">

                                    <div class="flex gap-4 justify-center items-center">
                                        <div>
                                            <img class="default-icon" src="./assets/image/check_dark.svg" alt="check">
                                            <img class="selected-icon hidden" src="./assets/image/check.svg"
                                                alt="check">
                                        </div>
                                        <div>
                                            <h1 class="body-text-1">Campaign based Landing Page</h1>
                                        </div>
                                    </div>


                                    <div class="flex space-x-8 text-sm font-medium ">
                                        <div>1</div>
                                        <div>$299/mo</div>
                                    </div>
                                </div>

                                <!-- 3rd add-ons   -->

                                <div
                                    class="addon-item flex items-center justify-between  rounded-[2.1875rem] border border-[#676767] p-[10px] mt-4 cursor-pointer">

                                    <div class="flex gap-4 justify-center items-center">
                                        <div>
                                            <img class="default-icon" src="./assets/image/check_dark.svg" alt="check">
                                            <img class="selected-icon hidden" src="./assets/image/check.svg"
                                                alt="check">
                                        </div>
                                        <div>
                                            <h1 class="body-text-1">AI Chat Receptionist</h1>
                                        </div>
                                    </div>


                                    <div class="flex space-x-8 text-sm font-medium ">
                                        <div></div>
                                        <div>$50/mo</div>
                                    </div>
                                </div>

                                <!-- 4th add-ons   -->

                                <div
                                    class="addon-item flex items-center justify-between  rounded-[2.1875rem] border border-[#676767] p-[10px] mt-4 cursor-pointer">

                                    <div class="flex gap-4 justify-center items-center">
                                        <div>
                                            <img class="default-icon" src="./assets/image/check_dark.svg" alt="check">
                                            <img class="selected-icon hidden" src="./assets/image/check.svg"
                                                alt="check">
                                        </div>
                                        <div>
                                            <h1 class="body-text-1">AI Knowledgebase Builder</h1>
                                        </div>
                                    </div>


                                    <div class="flex space-x-8 text-sm font-medium ">
                                        <div></div>
                                        <div>$50/mo</div>
                                    </div>
                                </div>


                                <!-- 5th add-ons   -->

                                <div
                                    class="addon-item flex items-center justify-between  rounded-[2.1875rem] border border-[#676767] p-[10px] mt-4 cursor-pointer">

                                    <div class="flex gap-4 justify-center items-center">
                                        <div>
                                            <img class="default-icon" src="./assets/image/check_dark.svg" alt="check">
                                            <img class="selected-icon hidden" src="./assets/image/check.svg"
                                                alt="check">
                                        </div>
                                        <div class="relative inline-block">
                                            <li class="page-nav relative list-none">
                                                Website Copy, Design and Development
                                                <span class="page-nav-container relative group">**</span>
                                                <div
                                                    class="page-nav-description absolute left-1/2 top-full mt-2 hidden group-hover:block bg-white p-2 border rounded shadow-md w-[300px] z-10">
                                                    <p class="text-black text-sm">
                                                        Pricing applies to standard business websites up to 5-6 unique
                                                        page
                                                        templates
                                                        (e.g., Home, About, Services, Blog, Contact), built on platforms
                                                        such as WordPress,
                                                        Webflow, or equivalent.
                                                    </p>
                                                </div>
                                            </li>
                                        </div>



                                    </div>


                                    <div class="flex space-x-8 text-sm font-medium ">
                                        <div>1</div>
                                        <div>$3000/project</div>
                                    </div>
                                </div>

                                <!-- 6th add-ons   -->
                                <div
                                    class="addon-item flex items-center justify-between  rounded-[2.1875rem] border border-[#676767] p-[10px] mt-4 cursor-pointer">

                                    <div class="flex gap-4 justify-center items-center">
                                        <div>
                                            <img class="default-icon" src="./assets/image/check_dark.svg" alt="check">
                                            <img class="selected-icon hidden" src="./assets/image/check.svg"
                                                alt="check">
                                        </div>
                                        <div>
                                            <h1 class="body-text-1">Website Maintenance On Wordpress</h1>
                                        </div>
                                    </div>


                                    <div class="flex space-x-8 text-sm font-medium ">
                                        <div>1</div>
                                        <div>$69/mo</div>
                                    </div>
                                </div>

                                <!-- 7th add-ons   -->
                                <div
                                    class="addon-item flex items-center justify-between  rounded-[2.1875rem] border border-[#676767] p-[10px] mt-4 cursor-pointer">

                                    <div class="flex gap-4 justify-center items-center">
                                        <div>
                                            <img class="default-icon" src="./assets/image/check_dark.svg" alt="check">
                                            <img class="selected-icon hidden" src="./assets/image/check.svg"
                                                alt="check">
                                        </div>
                                        <div>
                                            <h1 class="body-text-1">Email Campaign</h1>
                                        </div>
                                    </div>


                                    <div class="flex space-x-8 text-sm font-medium ">
                                        <div>1</div>
                                        <div>$199/campaign</div>
                                    </div>
                                </div>

                                <!-- 8th add-ons   -->
                                <div
                                    class="addon-item flex items-center justify-between  rounded-[2.1875rem] border border-[#676767] p-[10px] mt-4 cursor-pointer">

                                    <div class="flex gap-4 justify-center items-center">
                                        <div>
                                            <img class="default-icon" src="./assets/image/check_dark.svg" alt="check">
                                            <img class="selected-icon hidden" src="./assets/image/check.svg"
                                                alt="check">
                                        </div>
                                        <div>
                                            <h1 class="body-text-1">Unlimited Requests - Graphic Design</h1>
                                        </div>
                                    </div>


                                    <div class="flex space-x-8 text-sm font-medium ">
                                        <div></div>
                                        <div>$1500/mo</div>
                                    </div>
                                </div>

                                <!-- 9th add-ons   -->
                                <div
                                    class="addon-item flex items-center justify-between  rounded-[2.1875rem] border border-[#676767] p-[10px] mt-4 cursor-pointer">

                                    <div class="flex gap-4 justify-center items-center">
                                        <div>
                                            <img class="default-icon" src="./assets/image/check_dark.svg" alt="check">
                                            <img class="selected-icon hidden" src="./assets/image/check.svg"
                                                alt="check">
                                        </div>
                                        <div>
                                            <!-- <h1 class="body-text-1">Content and Copywriting (5-hrs Per Qty)</h1> -->
                                            <div class="relative inline-block mb-0">
                                                <li
                                                    class="page-nav relative list-none flex gap-[11px] justify-center items-center">
                                                    Content and Copywriting
                                                    <span class="page-nav-container relative group">
                                                        <img src="./assets/image/logo/info-logo.svg" alt="info">
                                                    </span>
                                                    <div
                                                        class="page-nav-description absolute right-0 top-full mt-2 hidden group-hover:block bg-white p-2 border rounded shadow-md  z-10">
                                                        <p class="text-black text-sm">
                                                            5hrs Per Qty/Per Brand
                                                        </p>
                                                    </div>
                                                </li>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="flex space-x-8 text-sm font-medium ">
                                        <div>1</div>
                                        <div>$750/mo</div>
                                    </div>
                                </div>

                                <!-- 10th add-ons   -->
                                <div
                                    class="addon-item flex items-center justify-between  rounded-[2.1875rem] border border-[#676767] p-[10px] mt-4 cursor-pointer">

                                    <div class="flex gap-4 justify-center items-center">
                                        <div>
                                            <img class="default-icon" src="./assets/image/check_dark.svg" alt="check">
                                            <img class="selected-icon hidden" src="./assets/image/check.svg"
                                                alt="check">
                                        </div>
                                        <div>
                                            <div class="relative inline-block mb-0">
                                                <li
                                                    class="page-nav relative list-none flex gap-[11px] justify-center items-center">
                                                    Additional Social
                                                    Media Account Management
                                                    <span class="page-nav-container relative group">
                                                        <img src="./assets/image/logo/info-logo.svg" alt="info">
                                                    </span>
                                                    <div
                                                        class="page-nav-description absolute right-0 top-full mt-2 hidden group-hover:block bg-white p-2 border rounded shadow-md  z-10">
                                                        <p class="text-black text-sm">
                                                          10 Posts Per Month/Per Brand
                                                        </p>
                                                    </div>
                                                </li>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="flex space-x-8 text-sm font-medium ">
                                        <div>1</div>
                                        <div>$200/mo</div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-span-1 ">
                                <div class="addons-menu-css-price">
                                    <h2 class="text-[var(--primary)] page-nav my-3">Order Summery</h2>
                                    <div class="flex justify-between my-3">
                                        <p>Plan Type :</p>
                                        <p>Essentials</p>
                                    </div>

                                    <div class="flex justify-between my-3">
                                        <p>Pricing :</p>
                                        <p>$3,499.00</p>
                                    </div>

                                    <div class="flex justify-between my-3">
                                        <p>Add-ons</p>
                                        <p><span id="total-amount">$0/mo</span></p>
                                    </div>

                                    <div class="flex justify-between my-3 py-3 border-t border-white">
                                        <p>Total</p>
                                        <p class="total-monthly-plan" id="monthly-price">$3,499.00</p>
                                    </div>
                                    <div class="mt-8 text-center">
                                        <button type="button"
                                            class="nextBtn w-full bg-[var(--primary)]  text-white px-6 py-2 rounded-full cta-font cursor-pointer hover:scale-105 transition-all duration-300 ease-in">Next</button>
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>
                </div>

            </fieldset>

            <!-- ———— STEP 2 ———— -->
            <fieldset data-step="1" class="hidden ">

                <div class="container mx-auto py-[20px]">
                    <div class="grid">
                        <div>
                            <h2 class="heading_2 text-[var(--primary)]">Client Service Agreement</h2>
                        </div>
                    </div>
                </div>

                <div class="container mx-auto">
                    <div class="grid grid-cols-1 lg:grid-cols-4 price-popup gap-0  gap-y-[30px]  md:gap-y-[0px] md:gap-6"
                        id="popup">

                        <div class="col-span-3 addons-menu-css">

                            <div class="md:py-[156px]">
                                <form class="bg-[#2b2b2b] p-10 rounded-xl w-[700px]">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                        <div>

                                            <input type="text" id="firstName" placeholder="First Name*"
                                                class="form-input mt-5 w-full px-4 py-2 rounded-full border border-gray-500 bg-transparent text-white placeholder-white/40"
                                                required />
                                        </div>
                                        <div>

                                            <input type="text" id="lastName" placeholder="Last Name*"
                                                class="form-input mt-5 w-full px-4 py-2 rounded-full border border-gray-500 bg-transparent text-white placeholder-white/40"
                                                required />
                                        </div>
                                        <div>

                                            <input type="text" id="companyName" placeholder="Company Name*"
                                                class="form-input mt-5 w-full px-4 py-2 rounded-full border border-gray-500 bg-transparent text-white placeholder-white/40"
                                                required />
                                        </div>
                                        <div>

                                            <input type="email" id="email" placeholder="Email*"
                                                class="form-input mt-5 w-full px-4 py-2 rounded-full border border-gray-500 bg-transparent text-white placeholder-white/40"
                                                required />
                                        </div>
                                    </div>


                                    <div class="flex items-start align-middle mt-4">
                                        <input type="checkbox" id="agreement"
                                            class="form-checkbox  mr-2 w-5 h-5 border border-gray-400 rounded" />
                                        <label for="agreement" class="text-white text-sm">
                                            Client Service Agreement.
                                            <a href="#" id="openModal" class="text-blue-500 underline">Read & Agree</a>
                                        </label>
                                    </div>
                                </form>

                            </div>

                            <div class="mt-8">
                                <button type="button"
                                    class="prevBtn bg-[var(--black)] border-1 border-white  text-white px-6 py-2 rounded-full cta-font cursor-pointer hover:scale-105 transition-all duration-300 ease-in">Previous</button>
                            </div>

                        </div>

                        <div class="col-span-1 ">
                            <div class="addons-menu-css-price">
                                <h2 class="text-[var(--primary)] page-nav my-3">Order Summery</h2>
                                <div class="flex justify-between my-3">
                                    <p>Plan Type :</p>
                                    <p>Essentials</p>
                                </div>

                                <div class="flex justify-between my-3">
                                    <p>Pricing :</p>
                                    <p>$3,499.00</p>
                                </div>

                                <div class="flex justify-between my-3">
                                    <p>Add-ons</p>
                                    <p><span id="total-amount">$0/mo</span></p>
                                </div>

                                <div class="flex justify-between my-3 py-3 border-t border-white">
                                    <p>Total</p>
                                    <p class="total-monthly-plan" id="monthly-price"></p>
                                </div>
                                <div class="mt-8 text-center">
                                    <button type="button"
                                        class="nextBtn w-full bg-[var(--primary)]  text-white px-2 py-2 rounded-full cta-font cursor-pointer hover:scale-105 transition-all duration-300 ease-in">Payment
                                        & Checkout</button>
                                </div>
                            </div>
                        </div>


                    </div>
                </div>
            </fieldset>

            <!-- ———— STEP 3 ———— -->
            <fieldset data-step="2" class="p-6 hidden">



                <stripe-buy-button buy-button-id="buy_btn_1RYXCpDAo2OreUHG3G0NQ2IT"
                    publishable-key="pk_test_51RYX7wDAo2OreUHGdcEW4IlCNTKS8EGwqvO9pQ9edTfiR8saG5a63snRajOBk4JLkcMfdB4RQjjjp965zmLwSQI900WJUCkycJ">
                </stripe-buy-button>


                <div class="mt-8 flex gap-10">

                    <button type="button"
                        class="prevBtn bg-[var(--black)] border-1 border-white  text-white px-6 py-2 rounded-full cta-font cursor-pointer hover:scale-105 transition-all duration-300 ease-in">Previous</button>
                    <button type="submit"
                        class="cta-font bg-[var(--primary)]  text-white px-4 py-2 rounded-full cta-font cursor-pointer hover:scale-105 transition-all duration-300 ease-in">Finish</button>


                </div>
            </fieldset>
        </form>
    </div>
</div>


<?php
include "footer.php"
    ?>



<script>


    // Add-ons popup and pricing
    const addonsPopup = document.getElementById('addonsPopup');
    const addonsBtn = document.getElementById('addonsBtn');
    const doneBtn = document.getElementById('done-button');
    const totalAmountEl = document.getElementById('total-amount');
    const monthlyPriceElems = document.querySelectorAll('.total-monthly-plan');
    const addonInfoElem = document.querySelector('.total-addon-service');
    const addonItems = document.querySelectorAll('.addon-item');
    const originalMonthlyPrice = 3499;

    let lastAddedAddonPrice = 0;

    addonItems.forEach(item => {
        item.addEventListener('click', () => {
            item.classList.toggle('selected');

            const defaultIcon = item.querySelector('.default-icon');
            const selectedIcon = item.querySelector('.selected-icon');

            defaultIcon?.classList.toggle('hidden');
            selectedIcon?.classList.toggle('hidden');

            updateTotal();
        });
    });

    function updateTotal() {
        let total = 0;
        let selectedCount = 0;

        document.querySelectorAll('.addon-item.selected').forEach(item => {
            const priceQtyDivs = item.querySelectorAll('.flex.space-x-8 > div');

            if (priceQtyDivs.length >= 2) {
                const qtyText = priceQtyDivs[0].textContent.trim();
                const priceText = priceQtyDivs[1].textContent.trim();

                const quantity = qtyText && !isNaN(qtyText) ? parseInt(qtyText, 10) : 1;
                const priceMatch = priceText.match(/[\₹$]?([\d,\.]+)/);

                if (priceMatch) {
                    const price = parseFloat(priceMatch[1].replace(/,/g, ''));
                    total += price * quantity;
                    selectedCount++;
                }
            }
        });

        // Update popup total
        totalAmountEl.textContent = `₹${total}/mo`;

        // Update final display price
        const finalPrice = originalMonthlyPrice + total;
        monthlyPriceElems.forEach(elem => {
            elem.textContent = `₹${finalPrice.toLocaleString()}/mo`;
        });

        // Update addon summary
        if (addonInfoElem) {
            addonInfoElem.textContent = `(${formatCurrency(originalMonthlyPrice)} + ${selectedCount} Add-ons)`;
        }

        return total;
    }

    function formatCurrency(amount) {
        return `₹${amount.toLocaleString()}`;
    }

    doneBtn?.addEventListener('click', () => {
        const newAddonTotal = updateTotal();
        lastAddedAddonPrice = newAddonTotal;
        addonsPopup?.classList.add('hidden');
    });

    addonsBtn?.addEventListener('click', () => {
        addonsPopup?.classList.remove('hidden');
        updateTotal(); // Show updated total and count when opening
    });

    addonsPopup?.addEventListener('click', (e) => {
        if (e.target === addonsPopup) {
            addonsPopup.classList.add('hidden');
        }
    });
</script>




<script>
    let currentStep = 0;
    const steps = document.querySelectorAll('fieldset[data-step]');
    const progressBar = document.getElementById('progressBar');
    const totalSteps = steps.length;

    const goToStep = (n) => {
        steps[currentStep].classList.add('hidden');
        currentStep = n;
        steps[currentStep].classList.remove('hidden');

        const progressPercent = ((currentStep + 1) / totalSteps) * 100;
        if (progressBar) progressBar.style.width = `${progressPercent}%`;

        updateStepIndicators();
    };

    const updateStepIndicators = () => {
        const stepElements = document.querySelectorAll('#stepIndicator .step');
        stepElements.forEach((stepEl, index) => {
            const icon = stepEl.querySelector('.step-icon');
            const label = stepEl.querySelector('span');

            if (index < currentStep) {
                icon.innerHTML = `<i class="fa-solid fa-check text-white text-sm"></i>`;
                icon.classList.remove('bg-gray-400');
                // icon.classList.add('bg-[var(--primary)]');
                icon.classList.add('bg-green-500');
                label.classList.remove('text-gray-400');
                label.classList.add('text-white');
            } else if (index === currentStep) {
                icon.textContent = index + 1;
                icon.classList.remove('bg-gray-400');
                icon.classList.add('bg-[var(--primary)]');
                label.classList.remove('text-gray-400');
                label.classList.add('text-white');
            } else {
                icon.textContent = index + 1;
                icon.classList.remove('bg-[var(--primary)]');
                icon.classList.add('bg-gray-400');
                label.classList.remove('text-white');
                label.classList.add('text-gray-400');
            }
        });
    };

    // Button Events
    document.querySelectorAll('.nextBtn').forEach(btn =>
        btn.addEventListener('click', () => goToStep(currentStep + 1))
    );

    document.querySelectorAll('.prevBtn').forEach(btn =>
        btn.addEventListener('click', () => goToStep(currentStep - 1))
    );
</script>




<!-- Modal -->
<div id="modal" class="fixed inset-0 bg-black flex items-center justify-center z-50 hidden">

    <div
        class=" text-white rounded-[1.87rem] max-w-6xl w-full p-6 shadow-lg relative border-4 border-[var(--primary)] aggrement-model">
        <button id="closeModal" class="absolute right-[45px] text-[30px] text-[#8F8F8F] cursor-pointer">
            <i class="fa-solid fa-xmark"></i>
        </button>
        <h2 class="heading_2 my-10 text-[var(--primary)]">Client Service Agreement.</h2>

        <h6 class="page-nav my-5"><b>Introduction</b></h6>

        <p>Occams Advisory (“Company” or “We”) respect your privacy and are committed to protecting it through our
            compliance with this policy.</p>
        <p>This policy describes the types of information we may collect from you or that you may provide when you visit
            the website occamsadvisory.com (our “Website“) and our practices for collecting, using, maintaining,
            protecting, and disclosing that information.</p>
        <p>This policy describes the types of information we may collect from you or that you may provide when you visit
            the website occamsadvisory.com (our “Website“) and our practices for collecting, using, maintaining,
            protecting, and disclosing that information.</p>
        <p>This policy applies to information we collect:</p>

        <ul>
            <li>On this Website.</li>
            <li>In email, text, and other electronic messages between you and this Website</li>
        </ul>

        <p>It does not apply to information collected by:</p>

        <ul>
            <li>Us offline or through any other means, including on any other website operated by Company or any third
                party; or</li>
            <li>Any third party, including through any application or content (including advertising) that may link to
                or be accessible from or on the Website.</li>

        </ul>

        <p>Please read this policy carefully to understand our policies and practices regarding your information
            and how we will treat it. If you do not agree with our policies and practices, your choice is not to use
            our Website. By accessing or using this Website, you agree to this privacy policy. This policy may
            change from time to time (see Changes to Our Privacy Policy). Your continued use of this Website after
            we make changes is deemed to be acceptance of those changes, so please check the policy periodically for
            updates.</p>

        <div class="text-left mt-[30px] flex align-middle  gap-6">

            <button
                class="bg-[var(--primary)] cta-font text-white px-6 py-2 rounded-full cta-font cursor-pointer hover:scale-105 transition-all duration-300 ease-in">
                Agree
            </button>
            <button
                class="bg-black cta-font text-white px-6 py-2 border-1 border-white rounded-full cta-font cursor-pointer hover:scale-105 transition-all duration-300 ease-in">
                Disagree
            </button>
        </div>
    </div>
</div>

<script>
    const openModal = document.getElementById('openModal');
    const closeModal = document.getElementById('closeModal');
    const modal = document.getElementById('modal');

    openModal.addEventListener('click', (e) => {
        e.preventDefault();
        modal.classList.remove('hidden');
    });

    closeModal.addEventListener('click', () => {
        modal.classList.add('hidden');
    });
</script>