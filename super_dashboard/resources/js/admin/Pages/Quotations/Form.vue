<script setup lang="ts">
/**
 * Quotation builder (create + edit a draft).
 *
 * Pick an agency, then one of THAT agency's packages: title, destination, the agency's effective
 * price, hotels, activities, transfers and terms are prefilled and stay fully editable.
 * Totals update live here, but the authoritative calculation happens on the server when saving.
 */
import { Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Info, LoaderCircle, Plus, Save, Trash2, TriangleAlert, UserRound } from '@lucide/vue';
import { computed, ref } from 'vue';
import LineList from '@/Components/sales/LineList.vue';
import { calculateQuote, quoteMoney } from '@/Components/sales/quotationMath';
import Button from '@/Components/ui/Button.vue';
import Card from '@/Components/ui/Card.vue';
import Field from '@/Components/ui/Field.vue';
import Input from '@/Components/ui/Input.vue';
import PageHeader from '@/Components/ui/PageHeader.vue';
import Select from '@/Components/ui/Select.vue';
import StatusBadge from '@/Components/ui/StatusBadge.vue';
import Textarea from '@/Components/ui/Textarea.vue';
import { useConfirm } from '@/composables/useConfirm';
import { useToast } from '@/composables/useToast';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { http, HttpError } from '@/lib/http';
import { hasRoute, route } from '@/lib/route';
import { formatMoney } from '@/lib/utils';
import type { Option } from '@/types';

interface HotelRow { name: string; location: string | null; nights: number | string | null; room_type: string | null }
interface ItemRow { description: string; quantity: number | string; unit_price: number | string }

interface QuotationData {
    id: number | null;
    reference: string | null;
    agency_id: number | null;
    lead_id: number | null;
    travel_package_id: number | null;
    customer_name: string;
    customer_email: string | null;
    customer_phone: string | null;
    destination: string | null;
    package_title: string | null;
    travel_start: string | null;
    travel_end: string | null;
    adults: number;
    children: number;
    adult_price: number;
    child_price: number;
    currency: string;
    hotels: HotelRow[];
    activities: string[];
    transfers: string[];
    items: ItemRow[];
    tax_rate: number;
    discount_type: string;
    discount_value: number;
    valid_until: string | null;
    terms: string | null;
    notes: string | null;
}

interface PackageOption {
    id: number;
    title: string;
    destination: string | null;
    duration: string | null;
    price: number | null;
    currency: string;
    pricing_label: string | null;
}

interface PackagePrefill {
    id: number;
    title: string;
    destination: string | null;
    nights: number;
    adult_price: number | null;
    currency: string;
    pricing_label: string;
    is_sample_price: boolean;
    hotels: HotelRow[];
    activities: string[];
    transfers: string[];
    terms: string | null;
}

const props = defineProps<{
    mode: 'create' | 'edit';
    quotation: QuotationData;
    lead: { id: number; name: string; status: string } | null;
    agencies: Option<number>[];
    packages: PackageOption[];
    packageHint: { pricing_label: string; is_sample_price: boolean } | null;
    currencies: string[];
    discountTypes: Option<string>[];
}>();

const confirm = useConfirm();
const toast = useToast();
const isEdit = props.mode === 'edit';

const form = useForm({
    agency_id: props.quotation.agency_id,
    lead_id: props.quotation.lead_id,
    travel_package_id: props.quotation.travel_package_id,
    customer_name: props.quotation.customer_name ?? '',
    customer_email: props.quotation.customer_email,
    customer_phone: props.quotation.customer_phone,
    destination: props.quotation.destination,
    package_title: props.quotation.package_title,
    travel_start: props.quotation.travel_start,
    travel_end: props.quotation.travel_end,
    adults: props.quotation.adults as number | string,
    children: props.quotation.children as number | string,
    adult_price: props.quotation.adult_price as number | string,
    child_price: props.quotation.child_price as number | string,
    currency: props.quotation.currency,
    hotels: props.quotation.hotels.map((hotel) => ({ ...hotel })) as HotelRow[],
    activities: [...props.quotation.activities],
    transfers: [...props.quotation.transfers],
    items: props.quotation.items.map((item) => ({ description: item.description, quantity: item.quantity, unit_price: item.unit_price })) as ItemRow[],
    tax_rate: props.quotation.tax_rate as number | string,
    discount_type: props.quotation.discount_type,
    discount_value: props.quotation.discount_value as number | string,
    valid_until: props.quotation.valid_until,
    terms: props.quotation.terms,
    notes: props.quotation.notes,
});

const errors = computed(() => form.errors as Record<string, string | undefined>);
const errorMap = computed(() => form.errors as Record<string, string>);

// --- Agency + package ----------------------------------------------------------------------------
const packageOptions = ref<PackageOption[]>(props.packages);
const loadingPackages = ref(false);
const loadingPrefill = ref(false);
const hint = ref(props.packageHint);
const packageNights = ref<number | null>(null);

const agencyLocked = computed(() => isEdit || props.lead !== null);
const selectedPackage = computed(() => packageOptions.value.find((option) => option.id === form.travel_package_id) ?? null);
const packageSelectOptions = computed(() => packageOptions.value.map((option) => ({
    value: option.id,
    label: [option.title, option.destination, option.price !== null ? formatMoney(option.price, option.currency) : null].filter(Boolean).join(' · '),
})));

async function onAgencyChange(value: string | number | null | undefined): Promise<void> {
    form.agency_id = value ? Number(value) : null;
    form.travel_package_id = null;
    hint.value = null;
    packageOptions.value = [];

    if (!form.agency_id) return;

    loadingPackages.value = true;
    try {
        packageOptions.value = (await http.get<{ packages: PackageOption[] }>(route('admin.quotations.packages', { agency: form.agency_id }))).packages;
    } catch {
        toast.error('The packages of this agency could not be loaded.');
    } finally {
        loadingPackages.value = false;
    }
}

const hasTripDetails = computed(() => Boolean(form.package_title || form.hotels.length || form.activities.length || form.transfers.length || form.terms || Number(form.adult_price) > 0));

async function onPackageChange(value: string | number | null | undefined): Promise<void> {
    form.travel_package_id = value ? Number(value) : null;
    hint.value = null;

    if (!form.travel_package_id || !form.agency_id) return;

    if (hasTripDetails.value) {
        const ok = await confirm({
            title: 'Use this package\'s details?',
            message: 'Title, destination, adult price, hotels, activities, transfers and terms are replaced with the package defaults. Cancel to keep what you have entered and only link the package.',
            confirmLabel: 'Replace details',
        });
        if (!ok) return;
    }

    loadingPrefill.value = true;
    try {
        const { package: prefill } = await http.get<{ package: PackagePrefill }>(route('admin.quotations.prefill', { agency: form.agency_id, package: form.travel_package_id }));

        form.package_title = prefill.title;
        form.destination = prefill.destination ?? form.destination;
        form.adult_price = prefill.adult_price ?? 0;
        form.currency = prefill.currency;
        form.hotels = prefill.hotels.map((hotel) => ({ ...hotel }));
        form.activities = [...prefill.activities];
        form.transfers = [...prefill.transfers];
        form.terms = prefill.terms;
        hint.value = { pricing_label: prefill.pricing_label, is_sample_price: prefill.is_sample_price };
        packageNights.value = prefill.nights > 0 ? prefill.nights : null;
        syncReturnDate(true);
    } catch (error) {
        toast.error(error instanceof HttpError && error.status === 404 ? 'This package is not available for the selected agency.' : 'The package details could not be loaded.');
    } finally {
        loadingPrefill.value = false;
    }
}

/** Departure + package length → return date (only when empty, or right after picking a package). */
function syncReturnDate(force = false): void {
    if (!form.travel_start || !packageNights.value || (form.travel_end && !force)) return;
    const date = new Date(`${form.travel_start}T00:00:00Z`);
    if (Number.isNaN(date.getTime())) return;
    date.setUTCDate(date.getUTCDate() + packageNights.value);
    form.travel_end = date.toISOString().slice(0, 10);
}

// --- Repeaters -----------------------------------------------------------------------------------
const addHotel = (): void => void form.hotels.push({ name: '', location: null, nights: null, room_type: null });
const removeHotel = (index: number): void => void form.hotels.splice(index, 1);
const addItem = (): void => void form.items.push({ description: '', quantity: 1, unit_price: 0 });
const removeItem = (index: number): void => void form.items.splice(index, 1);

// --- Live totals ---------------------------------------------------------------------------------
const totals = computed(() => calculateQuote({
    adults: form.adults,
    children: form.children,
    adult_price: form.adult_price,
    child_price: form.child_price,
    items: form.items,
    tax_rate: form.tax_rate,
    discount_type: form.discount_type,
    discount_value: form.discount_value,
}));
const money = (amount: number | string | null): string => quoteMoney(amount, form.currency);

// --- Submit --------------------------------------------------------------------------------------
const errorCount = computed(() => Object.keys(form.errors).length);

function submit(): void {
    const options = {
        preserveScroll: true,
        onError: () => {
            toast.error('The quotation was not saved. Please check the highlighted fields.');
            window.requestAnimationFrame(() => document.querySelector('[aria-invalid="true"], [role="alert"]')?.scrollIntoView({ behavior: 'smooth', block: 'center' }));
        },
    };

    if (isEdit && props.quotation.id) {
        form.transform(({ agency_id, lead_id, ...data }) => data).put(route('admin.quotations.update', props.quotation.id), options);
    } else {
        form.post(route('admin.quotations.store'), options);
    }
}

const backUrl = computed(() => (isEdit && props.quotation.id ? route('admin.quotations.show', props.quotation.id) : route('admin.quotations.index')));
const title = computed(() => (isEdit ? `Edit ${props.quotation.reference}` : 'New quotation'));
</script>

<template>
    <AdminLayout :title="title" :breadcrumbs="[{ label: 'Quotations', href: route('admin.quotations.index') }, ...(isEdit && quotation.id ? [{ label: quotation.reference ?? '', href: route('admin.quotations.show', quotation.id) }] : []), { label: isEdit ? 'Edit' : 'New quotation' }]">
        <PageHeader :title="title" :description="isEdit ? 'This quotation is still a draft – change anything, then save. Totals are recalculated when you save.' : 'Choose an agency and one of its packages, adjust the details and save the quotation as a draft.'">
            <template v-if="isEdit" #badge><StatusBadge status="draft" /></template>
            <template #actions>
                <Button variant="ghost" :href="backUrl"><ArrowLeft class="size-4" /> {{ isEdit ? 'Back to quotation' : 'All quotations' }}</Button>
            </template>
        </PageHeader>

        <form class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_340px]" novalidate @submit.prevent="submit">
            <div class="min-w-0 space-y-6">
                <p v-if="errorCount" class="flex items-start gap-2.5 rounded-lg border border-danger/25 bg-danger-soft px-4 py-3 text-[13px] font-medium text-danger" role="alert">
                    <TriangleAlert class="mt-0.5 size-4 shrink-0" aria-hidden="true" />
                    {{ errorCount === 1 ? 'One field needs your attention.' : `${errorCount} fields need your attention.` }}
                </p>

                <!-- Agency + package -->
                <Card title="Agency & package" description="The quotation is branded with this agency's logo, colours and contact details.">
                    <div class="grid gap-5 sm:grid-cols-2">
                        <Field label="Agency" :error="errors.agency_id" required :hint="lead ? 'Fixed by the lead this quotation is for.' : isEdit ? 'The agency of a quotation cannot be changed.' : undefined" v-slot="f">
                            <Select :model-value="form.agency_id" v-bind="f" :options="agencies" :placeholder="agencies.length > 1 ? 'Choose an agency…' : undefined" :disabled="agencyLocked" @update:model-value="onAgencyChange" />
                        </Field>
                        <Field label="Package" :error="errors.travel_package_id" optional v-slot="f">
                            <div class="relative">
                                <Select :model-value="form.travel_package_id" v-bind="f" :options="packageSelectOptions" :placeholder="!form.agency_id ? 'Choose an agency first' : loadingPackages ? 'Loading packages…' : 'No package (custom trip)'"
                                        :disabled="!form.agency_id || loadingPackages || loadingPrefill" @update:model-value="onPackageChange" />
                                <LoaderCircle v-if="loadingPackages || loadingPrefill" class="absolute right-9 top-1/2 size-4 -translate-y-1/2 animate-spin text-muted" aria-hidden="true" />
                            </div>
                        </Field>
                    </div>

                    <p v-if="form.agency_id && !loadingPackages && !packageOptions.length" class="mt-4 flex items-start gap-2 text-[13px] text-muted">
                        <Info class="mt-0.5 size-4 shrink-0" aria-hidden="true" /> This agency has no visible packages yet. You can still build a custom quotation.
                    </p>
                    <p v-else-if="selectedPackage && hint" class="mt-4 flex items-start gap-2 rounded-md bg-canvas px-3 py-2.5 text-[13px] text-body ring-1 ring-line">
                        <Info class="mt-0.5 size-4 shrink-0 text-info" aria-hidden="true" />
                        <span>
                            Prefilled from <strong class="font-semibold text-ink">{{ selectedPackage.title }}</strong><template v-if="selectedPackage.price !== null">
                            – listed at {{ formatMoney(selectedPackage.price, selectedPackage.currency) }} {{ hint.pricing_label }}</template>.
                            <template v-if="hint.is_sample_price"> This is still the sample price from the master catalogue – check it before sending.</template>
                            Everything below can be edited.
                        </span>
                    </p>
                </Card>

                <!-- Customer -->
                <Card title="Customer">
                    <template v-if="lead" #actions>
                        <Link v-if="hasRoute('admin.leads.show')" :href="route('admin.leads.show', lead.id)" class="inline-flex items-center gap-1.5 rounded-full bg-sunken px-2.5 py-1 text-xs font-medium text-body transition hover:bg-line">
                            <UserRound class="size-3.5" aria-hidden="true" /> Lead: {{ lead.name }}
                        </Link>
                    </template>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <Field label="Customer name" :error="errors.customer_name" required class="sm:col-span-2" v-slot="f">
                            <Input v-model="form.customer_name" v-bind="f" autocomplete="off" maxlength="160" />
                        </Field>
                        <Field label="E-mail" :error="errors.customer_email" hint="Needed to e-mail the quotation." v-slot="f">
                            <Input v-model="form.customer_email" v-bind="f" type="email" autocomplete="off" maxlength="190" />
                        </Field>
                        <Field label="Phone" :error="errors.customer_phone" v-slot="f">
                            <Input v-model="form.customer_phone" v-bind="f" type="tel" autocomplete="off" maxlength="40" />
                        </Field>
                    </div>
                </Card>

                <!-- Trip -->
                <Card title="Trip details">
                    <div class="grid gap-5 sm:grid-cols-2">
                        <Field label="Package title" :error="errors.package_title" hint="Shown as the trip name on the quotation." class="sm:col-span-2" v-slot="f">
                            <Input v-model="form.package_title" v-bind="f" maxlength="190" />
                        </Field>
                        <Field label="Destination" :error="errors.destination" class="sm:col-span-2" v-slot="f">
                            <Input v-model="form.destination" v-bind="f" maxlength="190" />
                        </Field>
                        <Field label="Departure date" :error="errors.travel_start" v-slot="f">
                            <Input v-model="form.travel_start" v-bind="f" type="date" @change="syncReturnDate()" />
                        </Field>
                        <Field label="Return date" :error="errors.travel_end" v-slot="f">
                            <Input v-model="form.travel_end" v-bind="f" type="date" :min="form.travel_start ?? undefined" />
                        </Field>
                        <Field label="Adults" :error="errors.adults" required v-slot="f">
                            <Input v-model="form.adults" v-bind="f" type="number" min="1" max="500" step="1" inputmode="numeric" />
                        </Field>
                        <Field label="Children" :error="errors.children" v-slot="f">
                            <Input v-model="form.children" v-bind="f" type="number" min="0" max="500" step="1" inputmode="numeric" />
                        </Field>
                    </div>
                </Card>

                <!-- Hotels -->
                <Card title="Hotels" description="Where the travellers stay. Leave empty if accommodation is not part of this quotation.">
                    <div v-if="form.hotels.length" class="space-y-3">
                        <div class="hidden gap-2 pr-10 text-[11.5px] font-medium uppercase tracking-wide text-muted sm:grid sm:grid-cols-12" aria-hidden="true">
                            <span class="col-span-4">Hotel</span><span class="col-span-3">Location</span><span class="col-span-3">Room type</span><span class="col-span-2">Nights</span>
                        </div>
                        <div v-for="(hotel, index) in form.hotels" :key="index">
                            <div class="flex items-start gap-2">
                                <div class="grid min-w-0 flex-1 grid-cols-2 gap-2 sm:grid-cols-12">
                                    <Input v-model="hotel.name" class="col-span-2 sm:col-span-4" placeholder="Hotel name" :aria-label="`Hotel ${index + 1} name`" :aria-invalid="errors[`hotels.${index}.name`] ? 'true' : undefined" maxlength="190" />
                                    <Input v-model="hotel.location" class="col-span-2 sm:col-span-3" placeholder="Location" :aria-label="`Hotel ${index + 1} location`" maxlength="120" />
                                    <Input v-model="hotel.room_type" class="sm:col-span-3" placeholder="Room type" :aria-label="`Hotel ${index + 1} room type`" maxlength="120" />
                                    <Input v-model="hotel.nights" class="sm:col-span-2" type="number" min="0" max="365" step="1" placeholder="Nights" :aria-label="`Hotel ${index + 1} nights`" :aria-invalid="errors[`hotels.${index}.nights`] ? 'true' : undefined" />
                                </div>
                                <Button variant="ghost" size="md" icon :aria-label="`Remove hotel ${index + 1}`" @click="removeHotel(index)"><Trash2 class="size-4" /></Button>
                            </div>
                            <p v-if="errors[`hotels.${index}.name`] || errors[`hotels.${index}.nights`]" class="mt-1 text-xs font-medium text-danger" role="alert">{{ errors[`hotels.${index}.name`] ?? errors[`hotels.${index}.nights`] }}</p>
                        </div>
                    </div>
                    <p v-else class="rounded-md border border-dashed border-line-strong px-3 py-3 text-[13px] text-muted">No hotels added.</p>
                    <Button variant="secondary" size="sm" class="mt-3" :disabled="form.hotels.length >= 20" @click="addHotel"><Plus class="size-3.5" /> Add hotel</Button>
                    <p v-if="errors.hotels" class="mt-2 text-xs font-medium text-danger" role="alert">{{ errors.hotels }}</p>
                </Card>

                <!-- Activities + transfers -->
                <div class="grid gap-6 xl:grid-cols-2">
                    <Card title="Activities" description="Tours and experiences included.">
                        <LineList v-model="form.activities" label="Activity" placeholder="e.g. Desert safari with dinner" :max="40" :errors="errorMap" error-key="activities" />
                        <p v-if="errors.activities" class="mt-2 text-xs font-medium text-danger" role="alert">{{ errors.activities }}</p>
                    </Card>
                    <Card title="Transfers" description="Airport pick-ups and transport.">
                        <LineList v-model="form.transfers" label="Transfer" placeholder="e.g. Private airport transfers" :max="20" :errors="errorMap" error-key="transfers" />
                        <p v-if="errors.transfers" class="mt-2 text-xs font-medium text-danger" role="alert">{{ errors.transfers }}</p>
                    </Card>
                </div>

                <!-- Pricing -->
                <Card title="Pricing" description="Per-person prices, optional extras, taxes and discount.">
                    <div class="grid gap-5 sm:grid-cols-3">
                        <Field label="Currency" :error="errors.currency" required v-slot="f">
                            <Select v-model="form.currency" v-bind="f" :options="currencies" />
                        </Field>
                        <Field label="Price per adult" :error="errors.adult_price" required v-slot="f">
                            <Input v-model="form.adult_price" v-bind="f" type="number" min="0" step="0.01" inputmode="decimal" :prefix="form.currency" />
                        </Field>
                        <Field label="Price per child" :error="errors.child_price" v-slot="f">
                            <Input v-model="form.child_price" v-bind="f" type="number" min="0" step="0.01" inputmode="decimal" :prefix="form.currency" />
                        </Field>
                    </div>

                    <div class="mt-6 border-t border-line pt-5">
                        <h3 class="text-[13px] font-semibold text-ink">Extra line items</h3>
                        <p class="mt-0.5 text-[13px] text-muted">Visa fees, upgrades, insurance, special requests…</p>

                        <div v-if="form.items.length" class="mt-4 space-y-3">
                            <div class="hidden gap-2 pr-10 text-[11.5px] font-medium uppercase tracking-wide text-muted sm:grid sm:grid-cols-12" aria-hidden="true">
                                <span class="col-span-5">Description</span><span class="col-span-2">Qty</span><span class="col-span-2">Unit price</span><span class="col-span-3 text-right">Amount</span>
                            </div>
                            <div v-for="(item, index) in form.items" :key="index">
                                <div class="flex items-start gap-2">
                                    <div class="grid min-w-0 flex-1 grid-cols-2 items-center gap-2 sm:grid-cols-12">
                                        <Input v-model="item.description" class="col-span-2 sm:col-span-5" placeholder="Description" :aria-label="`Line item ${index + 1} description`" :aria-invalid="errors[`items.${index}.description`] ? 'true' : undefined" maxlength="300" />
                                        <Input v-model="item.quantity" class="sm:col-span-2" type="number" min="0.01" max="1000" step="0.01" inputmode="decimal" placeholder="Qty" :aria-label="`Line item ${index + 1} quantity`" :aria-invalid="errors[`items.${index}.quantity`] ? 'true' : undefined" />
                                        <Input v-model="item.unit_price" class="sm:col-span-2" type="number" min="0" step="0.01" inputmode="decimal" placeholder="Unit price" :aria-label="`Line item ${index + 1} unit price`" :aria-invalid="errors[`items.${index}.unit_price`] ? 'true' : undefined" />
                                        <p class="col-span-2 text-right text-[13px] font-medium tabular-nums text-ink sm:col-span-3" :aria-label="`Line item ${index + 1} amount`">{{ money(totals.itemTotals[index] ?? 0) }}</p>
                                    </div>
                                    <Button variant="ghost" size="md" icon :aria-label="`Remove line item ${index + 1}`" @click="removeItem(index)"><Trash2 class="size-4" /></Button>
                                </div>
                                <p v-if="errors[`items.${index}.description`] || errors[`items.${index}.quantity`] || errors[`items.${index}.unit_price`]" class="mt-1 text-xs font-medium text-danger" role="alert">
                                    {{ errors[`items.${index}.description`] ?? errors[`items.${index}.quantity`] ?? errors[`items.${index}.unit_price`] }}
                                </p>
                            </div>
                        </div>
                        <Button variant="secondary" size="sm" class="mt-3" :disabled="form.items.length >= 40" @click="addItem"><Plus class="size-3.5" /> Add line item</Button>
                        <p v-if="errors.items" class="mt-2 text-xs font-medium text-danger" role="alert">{{ errors.items }}</p>
                    </div>

                    <div class="mt-6 grid gap-5 border-t border-line pt-5 sm:grid-cols-3">
                        <Field label="Discount" :error="errors.discount_type" v-slot="f">
                            <Select v-model="form.discount_type" v-bind="f" :options="discountTypes" />
                        </Field>
                        <Field v-if="form.discount_type !== 'none'" :label="form.discount_type === 'percent' ? 'Discount (%)' : 'Discount amount'" :error="errors.discount_value" v-slot="f">
                            <Input v-model="form.discount_value" v-bind="f" type="number" min="0" :max="form.discount_type === 'percent' ? 100 : undefined" step="0.01" inputmode="decimal"
                                   :prefix="form.discount_type === 'fixed' ? form.currency : undefined" :suffix="form.discount_type === 'percent' ? '%' : undefined" />
                        </Field>
                        <Field label="Taxes" :error="errors.tax_rate" hint="Applied after the discount." :class="form.discount_type === 'none' && 'sm:col-start-3'" v-slot="f">
                            <Input v-model="form.tax_rate" v-bind="f" type="number" min="0" max="100" step="0.01" inputmode="decimal" suffix="%" />
                        </Field>
                    </div>
                </Card>

                <!-- Validity + terms -->
                <Card title="Validity & terms">
                    <div class="grid gap-5">
                        <Field label="Valid until" :error="errors.valid_until" hint="Printed on the quotation. After this date prices may change." class="sm:max-w-xs" v-slot="f">
                            <Input v-model="form.valid_until" v-bind="f" type="date" />
                        </Field>
                        <Field label="Terms & conditions" :error="errors.terms" v-slot="f">
                            <Textarea v-model="form.terms" v-bind="f" :rows="6" maxlength="10000" placeholder="Payment terms, cancellation policy…" />
                        </Field>
                        <Field label="Notes for the customer" :error="errors.notes" hint="Printed on the quotation above the terms." v-slot="f">
                            <Textarea v-model="form.notes" v-bind="f" :rows="3" maxlength="5000" />
                        </Field>
                    </div>
                </Card>
            </div>

            <!-- Summary -->
            <aside class="lg:sticky lg:top-[88px]" aria-label="Quotation summary">
                <Card title="Summary" :padded="false">
                    <dl class="space-y-2.5 px-5 py-4 text-[13px]">
                        <div class="flex items-baseline justify-between gap-3">
                            <dt class="text-body">{{ Number(form.adults) || 0 }} × adult <span class="text-muted">@ {{ money(form.adult_price) }}</span></dt>
                            <dd class="whitespace-nowrap font-medium tabular-nums text-ink">{{ money(totals.adultsTotal) }}</dd>
                        </div>
                        <div v-if="Number(form.children) > 0" class="flex items-baseline justify-between gap-3">
                            <dt class="text-body">{{ form.children }} × child <span class="text-muted">@ {{ money(form.child_price) }}</span></dt>
                            <dd class="whitespace-nowrap font-medium tabular-nums text-ink">{{ money(totals.childrenTotal) }}</dd>
                        </div>
                        <div v-if="form.items.length" class="flex items-baseline justify-between gap-3">
                            <dt class="text-body">Extras <span class="text-muted">({{ form.items.length }})</span></dt>
                            <dd class="whitespace-nowrap font-medium tabular-nums text-ink">{{ money(totals.itemsTotal) }}</dd>
                        </div>
                        <div class="flex items-baseline justify-between gap-3 border-t border-line pt-2.5">
                            <dt class="font-medium text-ink">Subtotal</dt>
                            <dd class="whitespace-nowrap font-medium tabular-nums text-ink">{{ money(totals.subtotal) }}</dd>
                        </div>
                        <div v-if="totals.discountAmount > 0" class="flex items-baseline justify-between gap-3">
                            <dt class="text-body">Discount <span v-if="form.discount_type === 'percent'" class="text-muted">({{ Number(form.discount_value) || 0 }}%)</span></dt>
                            <dd class="whitespace-nowrap font-medium tabular-nums text-success">− {{ money(totals.discountAmount) }}</dd>
                        </div>
                        <div v-if="Number(form.tax_rate) > 0" class="flex items-baseline justify-between gap-3">
                            <dt class="text-body">Taxes <span class="text-muted">({{ Number(form.tax_rate) }}%)</span></dt>
                            <dd class="whitespace-nowrap font-medium tabular-nums text-ink">{{ money(totals.taxAmount) }}</dd>
                        </div>
                    </dl>
                    <div class="flex items-baseline justify-between gap-3 border-t border-line bg-canvas/60 px-5 py-4">
                        <span class="text-[13px] font-semibold text-ink">Total</span>
                        <span class="text-xl font-semibold tabular-nums tracking-tight text-ink" aria-live="polite">{{ money(totals.total) }}</span>
                    </div>
                    <div class="space-y-2.5 border-t border-line px-5 py-4">
                        <Button type="submit" variant="primary" block :loading="form.processing"><Save class="size-4" /> {{ isEdit ? 'Save changes' : 'Save as draft' }}</Button>
                        <Button variant="ghost" block :href="backUrl">Cancel</Button>
                        <p class="text-center text-xs leading-relaxed text-muted">The final totals are calculated on the server when you save. You can preview, download and send the quotation afterwards.</p>
                    </div>
                </Card>
            </aside>
        </form>
    </AdminLayout>
</template>
