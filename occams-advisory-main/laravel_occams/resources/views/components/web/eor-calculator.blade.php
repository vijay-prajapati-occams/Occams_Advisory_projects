<style>
    .wrap {
        max-width: 1300px;
        margin: 0 auto;
        padding: 28px 20px
    }

    .grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 28px;
    }

    @media (max-width: 980px) {
        .grid {
            grid-template-columns: 1fr
        }
    }

    .left {
        margin-top: 14px;
    }

    .left label {
        display: block;
        font-weight: 600;
        font-size: 18px;
        margin-bottom: 8px;
        color: #000;
    }

    .left span {
        display: block;
        font-weight: 400;
        font-size: 14px;
        margin-top: 6px;
        color: #000;
    }

    .left .annualSalary {
        margin-top: 40px;
    }

    input[type="number"] {
        width: 100%;
        padding: 10px 20px;
        border-radius: 10px;
        border: 1px solid #828383;
        background: #fff;
        font-size: 18px
    }

    .hint {
        font-size: 12px;
        color: #6b7280;
        margin: 6px 2px 2px
    }

    .left .inclusive {
        display: block;
        font-weight: 600;
        font-size: 18px;
        margin-bottom: 8px;
        color: #000;
    }

    .inclusive .benefits {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .benefits {
        display: flex;
        flex-direction: row;
        gap: 30px;
    }

    .benefits input {
        accent-color: var(--accent-2);
        border: 2px solid #A6A6A6;
        width: 18px;
        height: 18px;
        cursor: pointer;
        margin: 0;
    }

    .arrangement input {
        accent-color: var(--accent-2);
        border: 2px solid #A6A6A6;
        width: 18px;
        height: 18px;
        cursor: pointer;
        margin: 0;
    }

    .opt {
        display: flex !important;
        gap: 10px;
        font-size: 14px !important;
        font-weight: 400 !important;
        align-items: center;
    }

    .opt input {
        accent-color: var(--accent-2);
    }

    .panel {
        background: var(--panel);
        color: #fff;
        border-radius: 30px;
        padding: 20px;
        background-image: url('./assets/images/eor/calculator-background.webp');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
    }

    .panel_income {
        display: flex;
        gap: 20px;
        flex-direction: column;
        margin-bottom: 20px;
    }

    .panel_bg {
        background-color: #0000005C;
        padding: 28px 30px;
        border-radius: 20px;
    }

    .kpi h3 {
        margin: 0;
        font-size: 20px;
        font-weight: 500;
    }

    .kpi .val {
        font-size: 32px;
        font-weight: 600;
    }

    .kpi span {
        font-size: 16px;
        font-weight: 400;
    }

    .contact {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .contact .cta {
        border: none;
        background-color: #F36B21;
        color: white;
        padding: 13px 30px;
        border-radius: 30px;
        font-weight: 600;
        font-size: 18px;
        cursor: pointer
    }

    .hidden {
        display: none
    }

    input[type="number"]::-webkit-inner-spin-button,
    input[type="number"]::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    input[type="number"] {
        -moz-appearance: textfield;
    }


    .calculator {
        text-align: center;
        margin-bottom: 50px;
    }
</style>



<div class="wrap">
    <h1 class=" calculator heading-3">
        <span class="new-color">EOR Cost Calculator</span>
    </h1>

    <div class="grid">
        <section class="left">
            <label for="empCount">Number of Employees</label>
            <input id="empCount" type="number" min="1" step="1" value="1" />
            <span>Enter the total number of employees.</span>

            <label for="annualSalary" class="annualSalary">Average Annual Salary of the Employee (USD)</label>
            <input id="annualSalary" type="number" min="0" step="100" value="0"
                onfocus="if(this.value=='0') this.value=''" onblur="if(this.value=='') this.value='0'" />



            {{-- <span>Please enter a value above $2800 (to match the salary limit for ESIC)</span> --}}

            <div id="addons" class="group hidden">
                {{-- <div class="inclusive annualSalary">Is the salary inclusive of benefits (PF, medical, etc.)?</div> --}}
                <div class="inclusive annualSalary">Do you need to include benefits ?</div>
                <div class="benefits">
                    <label class="opt"><input type="radio" name="benefits" value="yes"> Yes</label>
                    <label class="opt"><input type="radio" name="benefits" value="no" checked> No</label>
                </div>

                <div class="inclusive annualSalary">Do you need hiring support?</div>
                <div class="benefits">
                    <label class="opt"><input type="radio" name="recruit" value="yes"> Yes</label>
                    <label class="opt"><input type="radio" name="recruit" value="no" checked> No</label>
                </div>

                <div class="inclusive annualSalary">Do you need IT asset support?</div>
                <div class="benefits">
                    <label class="opt"><input type="radio" name="it" value="yes"> Yes</label>
                    <label class="opt"><input type="radio" name="it" value="no" checked> No</label>
                </div>

                <div class="inclusive annualSalary">Preferred work arrangement:</div>
                <div class="arrangement">
                    <label class="opt"><input type="radio" name="cowork" value="home" checked>Work from
                        home</label>
                    <label class="opt"><input type="radio" name="cowork" value="std">Co-working space</label>
                    {{-- <label class="opt"><input type="radio" name="cowork" value="prem">Co-working space,
                        premium</label> --}}
                </div>
            </div>
        </section>

        <aside class="panel">
            <div class="panel_income">
                <div class="panel_bg kpi">
                    <h3>Annual Total Cost for India Team</h3>
                    <div class="val" id="kpiAnnual">$0</div>
                    <span>Total annual cost of running a team</span>
                </div>

                <div class="panel_bg kpi">
                    <h3>Monthly Cost per Employee (EOR)</h3>
                    <div class="val" id="kpiMonthlyAddons">$0</div>
                    <span>EOR Fees </span>
                </div>

                <div class="panel_bg kpi">
                    <h3>Monthly Cost per Employee (All Inclusive)</h3>
                    <div class="val" id="kpiMonthlyAll">$0</div>
                    <span>Salary + EOR Fees + Selected Ad-ons</span>
                </div>

                <div class="panel_bg kpi">
                    <h3>Start with EOR today!</h3>
                    <span>Let’s discuss how Remunance can handle payroll, compliance, and EOR services for
                        you.</span>
                </div>
            </div>

            <div class="contact-eor">
                <div class="mb-2 mt-4 text-center">
                    <a href="https://calendly.com/d/cs4f-dq4-zz2/free-15-minute-consultation-eor-services"
                        target="_blank" class="orange_button  cta-font">
                        <span class="btn-text-orange">Contact us now<i class="fas fa-arrow-right"></i></span>
                    </a>
                </div>
            </div>
        </aside>

    </div>
</div>

<div class="container">

</div>


{{-- <script>
    const PRICING = {
        EOR_BASE_PER_EMP_PM: 300,
        BENEFITS_UPLIFT_PCT: 0.10,
        RECRUITMENT_PCT: 0.15,
        RECRUITMENT_AMORTIZATION_MONTHS: 24,
        IT_ASSET_PM: 100,
        COWORK_STD_PM: 200,
        COWORK_PREM_PM: 350
    };

    const getById = id => document.getElementById(id);
    const fmtUSD = n => n.toLocaleString('en-US', {
        style: 'currency',
        currency: 'USD',
        maximumFractionDigits: 0
    });

    document.addEventListener('DOMContentLoaded', () => {
        const empCount = getById('empCount');
        const annualSalary = getById('annualSalary');
        const addons = getById('addons');
        const radios = Array.from(document.querySelectorAll('input[type="radio"]'));

        function salaryIsValid() {
            return (+annualSalary.value || 0) > 0;
        }

        function compute() {
            const n = Math.max(1, Math.floor(+empCount.value || 1));
            const annual = +annualSalary.value || 0;

            addons.classList.toggle('hidden', !salaryIsValid());

            if (!salaryIsValid()) {
                getById('kpiAnnual').textContent = '$0';
                getById('kpiMonthlyAddons').textContent = '$0';
                getById('kpiMonthlyAll').textContent = '$0';
                return;
            }

            const monthlySalaryPerEmp = annual / 12;

            const get = name => (document.querySelector(`input[name="${name}"]:checked`) || {}).value;
            const benefits = get('benefits') === 'yes';
            const recruit = get('recruit') === 'yes';
            const it = get('it') === 'yes';
            const cowork = get('cowork');

            const salaryWithBenefitsPM = benefits ?
                monthlySalaryPerEmp * (1 + PRICING.BENEFITS_UPLIFT_PCT) :
                monthlySalaryPerEmp;

            const eorBase = PRICING.EOR_BASE_PER_EMP_PM;
            const recruitPm = recruit ?
                ((annual * PRICING.RECRUITMENT_PCT) / PRICING.RECRUITMENT_AMORTIZATION_MONTHS) :
                0;
            const itPm = it ? PRICING.IT_ASSET_PM : 0;
            const coworkPm =
                cowork === 'std' ? PRICING.COWORK_STD_PM :
                cowork === 'prem' ? PRICING.COWORK_PREM_PM :
                0;

            const addonsPerEmpPM = eorBase + recruitPm + itPm + coworkPm;
            const monthlyAllPerEmp = salaryWithBenefitsPM + addonsPerEmpPM;
            const annualTeam = monthlyAllPerEmp * 12 * n;

            getById('kpiMonthlyAddons').textContent = fmtUSD(addonsPerEmpPM);
            getById('kpiMonthlyAll').textContent = fmtUSD(monthlyAllPerEmp);
            getById('kpiAnnual').textContent = fmtUSD(annualTeam);
        }

        [empCount, annualSalary, ...radios].forEach(el => {
            el.addEventListener('input', compute);
            el.addEventListener('change', compute);
        });

        compute();
    });
</script> --}}


<script>
    const PRICING = {
        EOR_BASE_PER_EMP_PM: 300, // This ensures the value stays at 300
        BENEFITS_UPLIFT_PCT: 0.10,
        RECRUITMENT_PCT: 0.15,
        RECRUITMENT_AMORTIZATION_MONTHS: 24,
        IT_ASSET_PM: 100,
        COWORK_STD_PM: 200,
        COWORK_PREM_PM: 350
    };

    const getById = id => document.getElementById(id);
    const fmtUSD = n => n.toLocaleString('en-US', {
        style: 'currency',
        currency: 'USD',
        maximumFractionDigits: 0
    });

    document.addEventListener('DOMContentLoaded', () => {
        const empCount = getById('empCount');
        const annualSalary = getById('annualSalary');
        const addons = getById('addons');
        const radios = Array.from(document.querySelectorAll('input[type="radio"]'));

        function salaryIsValid() {
            return (+annualSalary.value || 0) > 0;
        }

        function compute() {
            const n = Math.max(1, Math.floor(+empCount.value || 1));
            const annual = +annualSalary.value || 0;

            addons.classList.toggle('hidden', !salaryIsValid());

            if (!salaryIsValid()) {
                getById('kpiAnnual').textContent = '$0';
                getById('kpiMonthlyAddons').textContent = '$0';
                getById('kpiMonthlyAll').textContent = '$0';
                return;
            }

            const monthlySalaryPerEmp = annual / 12;

            const get = name => (document.querySelector(`input[name="${name}"]:checked`) || {}).value;
            const benefits = get('benefits') === 'yes';
            const recruit = get('recruit') === 'yes';
            const it = get('it') === 'yes';
            const cowork = get('cowork');

            const salaryWithBenefitsPM = benefits ?
                monthlySalaryPerEmp * (1 + PRICING.BENEFITS_UPLIFT_PCT) :
                monthlySalaryPerEmp;

            const eorBase = PRICING.EOR_BASE_PER_EMP_PM;

            const recruitPm = recruit ?
                ((annual * PRICING.RECRUITMENT_PCT) / PRICING.RECRUITMENT_AMORTIZATION_MONTHS) :
                0;
            const itPm = it ? PRICING.IT_ASSET_PM : 0;
            const coworkPm =
                cowork === 'std' ? PRICING.COWORK_STD_PM :
                cowork === 'prem' ? PRICING.COWORK_PREM_PM :
                0;

            // Total Addons (Base + Extras) - Used for the Grand Total calculation
            const totalServicesPM = eorBase + recruitPm + itPm + coworkPm;

            // Grand Total Calculation
            const monthlyAllPerEmp = salaryWithBenefitsPM + totalServicesPM;
            const annualTeam = monthlyAllPerEmp * 12 * n;

            // --- UPDATED DISPLAY LOGIC BELOW ---

            // 1. Monthly Cost per Employee (EOR):
            // Changed from 'totalServicesPM' to 'eorBase' to keep it strictly at $300
            getById('kpiMonthlyAddons').textContent = fmtUSD(eorBase);

            // 2. Monthly Cost per Employee (All Inclusive):
            // Keeps using the total sum so the math remains correct for the final total
            getById('kpiMonthlyAll').textContent = fmtUSD(monthlyAllPerEmp);

            // 3. Annual Total
            getById('kpiAnnual').textContent = fmtUSD(annualTeam);
        }

        [empCount, annualSalary, ...radios].forEach(el => {
            el.addEventListener('input', compute);
            el.addEventListener('change', compute);
        });

        compute();
    });
</script>
