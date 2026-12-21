<script setup lang="ts">
/**
 * Destination Manager – countries and their regions (list + modal create / edit).
 */
import { router, useForm } from '@inertiajs/vue3';
import { Ellipsis, Flag, MapPinned, Pencil, Plus, Trash2, Undo2 } from '@lucide/vue';
import { computed, ref } from 'vue';
import GeoTabs from '@/Components/catalog/GeoTabs.vue';
import Button from '@/Components/ui/Button.vue';
import DataTable, { type Column } from '@/Components/ui/DataTable.vue';
import Dropdown from '@/Components/ui/Dropdown.vue';
import DropdownItem from '@/Components/ui/DropdownItem.vue';
import EmptyState from '@/Components/ui/EmptyState.vue';
import Field from '@/Components/ui/Field.vue';
import Input from '@/Components/ui/Input.vue';
import Modal from '@/Components/ui/Modal.vue';
import PageHeader from '@/Components/ui/PageHeader.vue';
import Pagination from '@/Components/ui/Pagination.vue';
import SearchInput from '@/Components/ui/SearchInput.vue';
import Select from '@/Components/ui/Select.vue';
import StatusBadge from '@/Components/ui/StatusBadge.vue';
import Switch from '@/Components/ui/Switch.vue';
import { useConfirm } from '@/composables/useConfirm';
import { usePermissions } from '@/composables/usePermissions';
import { useTable } from '@/composables/useTable';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { route } from '@/lib/route';
import type { Paginated, TableFilters } from '@/types';

interface RegionRow {
    id: number;
    name: string;
    destinations_count: number;
}

interface CountryRow {
    id: number;
    name: string;
    iso2: string;
    continent: string | null;
    currency_code: string | null;
    latitude: number | null;
    longitude: number | null;
    is_active: boolean;
    destinations_count: number;
    regions_count: number;
    regions: RegionRow[];
}

interface Filters extends TableFilters {
    continent: string | null;
    usage: string | null;
}

const props = defineProps<{
    countries: Paginated<CountryRow>;
    filters: Filters;
    continents: string[];
    stats: { destinations: number; active: number; countries: number; regions: number };
}>();

const { can } = usePermissions();
const confirm = useConfirm();
const canManage = computed(() => can('catalog.manage'));
const table = useTable<Filters>(route('admin.countries.index'), props.filters, { only: ['countries', 'filters', 'stats'] });

const columns: Column[] = [
    { key: 'name', label: 'Country', sortable: true },
    { key: 'continent', label: 'Continent', sortable: true },
    { key: 'currency_code', label: 'Currency' },
    { key: 'regions', label: 'Regions' },
    { key: 'destinations_count', label: 'Destinations', sortable: true, align: 'right' },
    { key: 'is_active', label: 'Status' },
];

const hasFilters = computed(() => Boolean(table.filters.search || table.filters.continent || table.filters.usage));

/* ------------------------------------------------------------------ country modal */

const countryOpen = ref(false);
const editingCountry = ref<CountryRow | null>(null);

type CountryForm = {
    name: string;
    iso2: string;
    continent: string | null;
    currency_code: string | null;
    latitude: number | string | null;
    longitude: number | string | null;
    is_active: boolean;
};

const countryForm = useForm<CountryForm>({ name: '', iso2: '', continent: null, currency_code: null, latitude: null, longitude: null, is_active: true });

function openCountry(country: CountryRow | null): void {
    editingCountry.value = country;
    countryForm.clearErrors();
    countryForm.defaults({
        name: country?.name ?? '',
        iso2: country?.iso2 ?? '',
        continent: country?.continent ?? null,
        currency_code: country?.currency_code ?? null,
        latitude: country?.latitude ?? null,
        longitude: country?.longitude ?? null,
        is_active: country?.is_active ?? true,
    });
    countryForm.reset();
    countryOpen.value = true;
}

function saveCountry(): void {
    const options = { preserveScroll: true, onSuccess: () => (countryOpen.value = false) };

    if (editingCountry.value) countryForm.put(route('admin.countries.update', editingCountry.value.id), options);
    else countryForm.post(route('admin.countries.store'), options);
}

async function destroyCountry(country: CountryRow): Promise<void> {
    if (country.destinations_count > 0) {
        await confirm({
            title: `${country.name} cannot be deleted`,
            message: `${country.destinations_count} ${country.destinations_count === 1 ? 'destination belongs' : 'destinations belong'} to this country. Move or delete them first, or mark the country inactive so it is no longer offered.`,
            confirmLabel: 'OK',
            cancelLabel: 'Close',
        });
        return;
    }

    const ok = await confirm({
        title: `Delete ${country.name}?`,
        message: country.regions_count
            ? `The country and its ${country.regions_count} ${country.regions_count === 1 ? 'region' : 'regions'} will be removed. No destinations are affected.`
            : 'No destinations use this country. It will be removed from the list.',
        confirmLabel: 'Delete country',
        tone: 'danger',
    });
    if (ok) router.delete(route('admin.countries.destroy', country.id), { preserveScroll: true });
}

/* ------------------------------------------------------------------ region modal */

const regionOpen = ref(false);
const regionCountry = ref<CountryRow | null>(null);
const editingRegion = ref<RegionRow | null>(null);
const regionForm = useForm<{ name: string }>({ name: '' });

function openRegion(country: CountryRow, region: RegionRow | null): void {
    regionCountry.value = country;
    editingRegion.value = region;
    regionForm.clearErrors();
    regionForm.defaults({ name: region?.name ?? '' });
    regionForm.reset();
    regionOpen.value = true;
}

function saveRegion(): void {
    if (!regionCountry.value) return;
    const options = { preserveScroll: true, onSuccess: () => (regionOpen.value = false) };

    if (editingRegion.value) {
        regionForm.put(route('admin.countries.regions.update', { country: regionCountry.value.id, region: editingRegion.value.id }), options);
    } else {
        regionForm.post(route('admin.countries.regions.store', regionCountry.value.id), options);
    }
}

async function destroyRegion(): Promise<void> {
    const country = regionCountry.value;
    const region = editingRegion.value;
    if (!country || !region) return;

    const ok = await confirm({
        title: `Remove ${region.name}?`,
        message: region.destinations_count
            ? `${region.destinations_count} ${region.destinations_count === 1 ? 'destination is' : 'destinations are'} filed under this region. They stay in ${country.name} and simply lose their region.`
            : `The region will be removed from ${country.name}.`,
        confirmLabel: 'Remove region',
        tone: 'danger',
    });
    if (ok) {
        router.delete(route('admin.countries.regions.destroy', { country: country.id, region: region.id }), { preserveScroll: true, onSuccess: () => (regionOpen.value = false) });
    }
}
</script>

<template>
    <AdminLayout title="Countries & regions" :breadcrumbs="[{ label: 'Destination Manager', href: route('admin.destinations.index') }, { label: 'Countries & regions' }]">
        <PageHeader title="Destination Manager" description="The geography behind the catalogue: countries, their regions, and the tourism destinations that packages and agency websites are built on.">
            <template #actions>
                <Button v-if="canManage" variant="secondary" @click="openCountry(null)"><Plus class="size-4" /> Add country</Button>
                <Button v-if="canManage" variant="accent" :href="route('admin.destinations.create')"><Plus class="size-4" /> Add destination</Button>
            </template>
        </PageHeader>

        <div class="card overflow-hidden">
            <GeoTabs current="countries" :stats="stats" />

            <div class="flex flex-wrap items-center gap-2 border-b border-line px-5 py-3">
                <SearchInput v-model="table.filters.search" placeholder="Search country, ISO code or region…" />
                <Select v-model="table.filters.continent" :options="continents" placeholder="All continents" class="w-44" size="sm" aria-label="Filter by continent" />
                <Select v-model="table.filters.usage" :options="[{ value: 'used', label: 'With destinations' }, { value: 'unused', label: 'Without destinations' }]" placeholder="Any usage" class="w-48" size="sm" aria-label="Filter by usage" />
                <Button v-if="hasFilters" variant="ghost" size="sm" @click="table.reset()"><Undo2 class="size-3.5" /> Reset</Button>
                <span class="ml-auto text-xs text-muted">{{ stats.countries }} countries · {{ stats.regions }} regions</span>
            </div>

            <DataTable :rows="countries.data" :columns="columns" :sort="table.filters.sort" :direction="table.filters.direction" @sort="table.sortBy">
                <template #cell-name="{ row }">
                    <span class="flex items-center gap-3">
                        <span class="inline-flex h-7 w-9 shrink-0 items-center justify-center rounded-md border border-line-strong bg-canvas font-mono text-[11.5px] font-semibold text-ink">{{ row.iso2 }}</span>
                        <button v-if="canManage" type="button" class="truncate text-left font-medium text-ink hover:underline" @click="openCountry(row)">{{ row.name }}</button>
                        <span v-else class="truncate font-medium text-ink">{{ row.name }}</span>
                    </span>
                </template>
                <template #cell-continent="{ row }">{{ row.continent ?? '—' }}</template>
                <template #cell-currency_code="{ row }"><span class="font-mono text-[12px]">{{ row.currency_code ?? '—' }}</span></template>
                <template #cell-regions="{ row }">
                    <span class="flex max-w-md flex-wrap items-center gap-1.5 whitespace-normal">
                        <template v-for="region in row.regions" :key="region.id">
                            <button v-if="canManage" type="button" class="inline-flex items-center gap-1 rounded-full bg-sunken px-2 py-0.5 text-xs text-body ring-1 ring-inset ring-line-strong/60 transition hover:bg-line hover:text-ink"
                                    :aria-label="`Edit region ${region.name}`" @click="openRegion(row, region)">
                                {{ region.name }}
                                <span v-if="region.destinations_count" class="tabular-nums text-muted">· {{ region.destinations_count }}</span>
                            </button>
                            <span v-else class="inline-flex rounded-full bg-sunken px-2 py-0.5 text-xs text-body ring-1 ring-inset ring-line-strong/60">{{ region.name }}</span>
                        </template>
                        <button v-if="canManage" type="button" class="inline-flex items-center gap-1 rounded-full border border-dashed border-line-strong px-2 py-0.5 text-xs text-muted transition hover:border-ink hover:text-ink"
                                :aria-label="`Add a region to ${row.name}`" @click="openRegion(row, null)">
                            <Plus class="size-3" aria-hidden="true" /> Region
                        </button>
                        <span v-else-if="!row.regions.length" class="text-muted">—</span>
                    </span>
                </template>
                <template #cell-destinations_count="{ row }">
                    <a v-if="row.destinations_count" :href="route('admin.destinations.index', { country: row.id })" class="font-medium text-ink underline decoration-line-strong underline-offset-2 hover:decoration-ink">{{ row.destinations_count }}</a>
                    <span v-else class="text-muted">0</span>
                </template>
                <template #cell-is_active="{ row }"><StatusBadge :status="row.is_active ? 'active' : 'inactive'" /></template>

                <template v-if="canManage" #actions="{ row }">
                    <Dropdown>
                        <template #trigger>
                            <Button variant="ghost" size="sm" icon :aria-label="`Actions for ${row.name}`"><Ellipsis class="size-4" /></Button>
                        </template>
                        <DropdownItem :icon="Pencil" @select="openCountry(row)">Edit country</DropdownItem>
                        <DropdownItem :icon="Plus" @select="openRegion(row, null)">Add region</DropdownItem>
                        <DropdownItem :icon="MapPinned" :href="route('admin.destinations.index', { country: row.id })">View destinations</DropdownItem>
                        <DropdownItem separator />
                        <DropdownItem :icon="Trash2" tone="danger" @select="destroyCountry(row)">Delete</DropdownItem>
                    </Dropdown>
                </template>

                <template #empty>
                    <EmptyState :icon="Flag" :title="hasFilters ? 'No countries match these filters' : 'No countries yet'"
                                :description="hasFilters ? 'Try a different search or clear the filters.' : 'Add a country before creating destinations in it.'">
                        <Button v-if="hasFilters" variant="secondary" @click="table.reset()">Clear filters</Button>
                        <Button v-else-if="canManage" variant="accent" @click="openCountry(null)"><Plus class="size-4" /> Add country</Button>
                    </EmptyState>
                </template>
            </DataTable>

            <div class="border-t border-line"><Pagination :meta="countries" :only="['countries', 'filters']" /></div>
        </div>

        <!-- Country create / edit -->
        <Modal v-model:open="countryOpen" :title="editingCountry ? `Edit ${editingCountry.name}` : 'Add country'" description="Countries group destinations and provide the default map position.">
            <form id="country-form" novalidate class="grid gap-x-4 gap-y-5 sm:grid-cols-2" @submit.prevent="saveCountry">
                <Field class="sm:col-span-2" label="Country name" :error="countryForm.errors.name" required v-slot="f">
                    <Input v-model="countryForm.name" maxlength="120" placeholder="e.g. Sri Lanka" v-bind="f" />
                </Field>
                <Field label="ISO code" :error="countryForm.errors.iso2" required hint="Two letters (ISO 3166-1), e.g. LK." v-slot="f">
                    <Input v-model="countryForm.iso2" maxlength="2" placeholder="LK" class="font-mono uppercase" autocapitalize="characters" spellcheck="false" v-bind="f" />
                </Field>
                <Field label="Currency code" :error="countryForm.errors.currency_code" optional hint="Three letters (ISO 4217), e.g. LKR." v-slot="f">
                    <Input v-model="countryForm.currency_code" maxlength="3" placeholder="LKR" class="font-mono uppercase" autocapitalize="characters" spellcheck="false" v-bind="f" />
                </Field>
                <Field class="sm:col-span-2" label="Continent" :error="countryForm.errors.continent" optional v-slot="f">
                    <Select v-model="countryForm.continent" :options="continents" placeholder="Not set" v-bind="f" />
                </Field>
                <Field label="Latitude" :error="countryForm.errors.latitude" optional hint="-90 to 90" v-slot="f">
                    <Input v-model="countryForm.latitude" type="number" min="-90" max="90" step="0.000001" inputmode="decimal" v-bind="f" />
                </Field>
                <Field label="Longitude" :error="countryForm.errors.longitude" optional hint="-180 to 180" v-slot="f">
                    <Input v-model="countryForm.longitude" type="number" min="-180" max="180" step="0.000001" inputmode="decimal" v-bind="f" />
                </Field>
                <div class="sm:col-span-2">
                    <Switch v-model="countryForm.is_active" label="Active" description="Inactive countries are kept for existing destinations but flagged in lists." />
                </div>
            </form>
            <template #footer>
                <Button variant="secondary" @click="countryOpen = false">Cancel</Button>
                <Button variant="primary" type="submit" form="country-form" :loading="countryForm.processing">{{ editingCountry ? 'Save country' : 'Add country' }}</Button>
            </template>
        </Modal>

        <!-- Region create / edit -->
        <Modal v-model:open="regionOpen" size="sm" :title="editingRegion ? `Edit ${editingRegion.name}` : 'Add region'" :description="regionCountry ? `A state, province or emirate of ${regionCountry.name}.` : undefined">
            <form id="region-form" novalidate @submit.prevent="saveRegion">
                <Field label="Region name" :error="regionForm.errors.name" required v-slot="f">
                    <Input v-model="regionForm.name" maxlength="120" placeholder="e.g. Southern Province" v-bind="f" />
                </Field>
                <p v-if="editingRegion?.destinations_count" class="mt-3 text-xs text-muted">
                    {{ editingRegion.destinations_count }} {{ editingRegion.destinations_count === 1 ? 'destination is' : 'destinations are' }} filed under this region.
                </p>
            </form>
            <template #footer>
                <Button v-if="editingRegion" variant="ghost" class="mr-auto text-danger" @click="destroyRegion"><Trash2 class="size-4" /> Remove</Button>
                <Button variant="secondary" @click="regionOpen = false">Cancel</Button>
                <Button variant="primary" type="submit" form="region-form" :loading="regionForm.processing">{{ editingRegion ? 'Save region' : 'Add region' }}</Button>
            </template>
        </Modal>
    </AdminLayout>
</template>
