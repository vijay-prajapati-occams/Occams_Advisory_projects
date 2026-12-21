<script setup lang="ts">
/**
 * Destination Manager – tourism destinations of the master catalogue.
 * Countries and regions live on the sibling tab (Destinations/Countries.vue).
 */
import { Link, router } from '@inertiajs/vue3';
import { CircleCheck, CircleOff, Ellipsis, Globe, ImageOff, MapPinned, Package, Pencil, Plus, Star, Trash2, Undo2 } from '@lucide/vue';
import { computed } from 'vue';
import GeoTabs from '@/Components/catalog/GeoTabs.vue';
import Badge from '@/Components/ui/Badge.vue';
import Button from '@/Components/ui/Button.vue';
import DataTable, { type Column } from '@/Components/ui/DataTable.vue';
import Dropdown from '@/Components/ui/Dropdown.vue';
import DropdownItem from '@/Components/ui/DropdownItem.vue';
import EmptyState from '@/Components/ui/EmptyState.vue';
import PageHeader from '@/Components/ui/PageHeader.vue';
import Pagination from '@/Components/ui/Pagination.vue';
import SearchInput from '@/Components/ui/SearchInput.vue';
import Select from '@/Components/ui/Select.vue';
import StatusBadge from '@/Components/ui/StatusBadge.vue';
import { useConfirm } from '@/composables/useConfirm';
import { usePermissions } from '@/composables/usePermissions';
import { useTable } from '@/composables/useTable';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { route } from '@/lib/route';
import type { Option, Paginated, TableFilters } from '@/types';

interface DestinationRow {
    id: number;
    name: string;
    slug: string;
    type: string;
    type_label: string;
    country: string | null;
    iso2: string | null;
    region: string | null;
    parent: string | null;
    image: string | null;
    is_active: boolean;
    is_featured: boolean;
    sort_order: number;
    packages_count: number;
    published_packages_count: number;
    websites_count: number;
    updated_at: string | null;
}

interface Filters extends TableFilters {
    country: string | null;
    type: string | null;
    active: string | null;
}

const props = defineProps<{
    destinations: Paginated<DestinationRow>;
    filters: Filters;
    countries: Option<number>[];
    types: Option<string>[];
    stats: { destinations: number; active: number; countries: number; regions: number };
}>();

const { can } = usePermissions();
const confirm = useConfirm();
const canManage = computed(() => can('catalog.manage'));
const table = useTable<Filters>(route('admin.destinations.index'), props.filters, { only: ['destinations', 'filters', 'stats'] });

const columns: Column[] = [
    { key: 'name', label: 'Destination', sortable: true },
    { key: 'type', label: 'Type', sortable: true },
    { key: 'country', label: 'Country / region' },
    { key: 'packages_count', label: 'Packages', sortable: true, align: 'right' },
    { key: 'websites_count', label: 'Websites', sortable: true, align: 'right' },
    { key: 'is_active', label: 'Status', sortable: true },
    { key: 'sort_order', label: 'Order', sortable: true, align: 'right' },
];

const hasFilters = computed(() => Boolean(table.filters.search || table.filters.country || table.filters.type || table.filters.active));

function setActive(ids: number[], active: boolean): void {
    router.post(route('admin.destinations.bulk'), { action: active ? 'activate' : 'deactivate', ids }, { preserveScroll: true, onSuccess: () => (table.selected.value = []) });
}

async function deactivate(ids: number[]): Promise<void> {
    const rows = props.destinations.data.filter((row) => ids.includes(row.id));
    const single = rows.length === 1 ? rows[0] : null;
    const used = rows.reduce((sum, row) => sum + row.websites_count, 0);

    const ok = await confirm({
        title: single ? `Deactivate ${single.name}?` : `Deactivate ${ids.length} destinations?`,
        message: `Inactive destinations are hidden on agency websites and cannot be chosen for new websites.${used ? ' Websites that already feature them stop showing them.' : ''} Their packages are not changed. You can reactivate at any time.`,
        confirmLabel: 'Deactivate',
        tone: 'danger',
    });
    if (ok) setActive(ids, false);
}

async function destroy(row: DestinationRow): Promise<void> {
    // In use: deleting would orphan packages or websites – explain, and offer the safe alternative.
    if (row.packages_count > 0 || row.websites_count > 0) {
        const reasons = [
            row.packages_count ? `${row.packages_count} master ${row.packages_count === 1 ? 'package belongs' : 'packages belong'} to it` : null,
            row.websites_count ? `${row.websites_count} agency ${row.websites_count === 1 ? 'website features' : 'websites feature'} it` : null,
        ].filter(Boolean).join(' and ');

        if (!row.is_active) {
            await confirm({ title: `${row.name} cannot be deleted`, message: `${reasons}. It is already inactive, so it is hidden from websites.`, confirmLabel: 'OK', cancelLabel: 'Close' });
            return;
        }

        const ok = await confirm({
            title: `${row.name} cannot be deleted`,
            message: `${reasons}. Deactivate it instead: it is hidden from websites and from the website wizard, and nothing is lost.`,
            confirmLabel: 'Deactivate instead',
            tone: 'danger',
        });
        if (ok) setActive([row.id], false);
        return;
    }

    const ok = await confirm({
        title: `Delete ${row.name}?`,
        message: 'No packages or websites use this destination. It will be removed from the catalogue.',
        confirmLabel: 'Delete destination',
        tone: 'danger',
    });
    if (ok) router.delete(route('admin.destinations.destroy', row.id), { preserveScroll: true });
}
</script>

<template>
    <AdminLayout title="Destination Manager" :breadcrumbs="[{ label: 'Destination Manager' }]">
        <PageHeader title="Destination Manager" description="The geography behind the catalogue: countries, their regions, and the tourism destinations that packages and agency websites are built on.">
            <template #actions>
                <Button v-if="canManage" variant="accent" :href="route('admin.destinations.create')"><Plus class="size-4" /> Add destination</Button>
            </template>
        </PageHeader>

        <dl class="mb-5 grid grid-cols-2 gap-3 lg:grid-cols-4">
            <div v-for="item in [
                { label: 'Destinations', value: stats.destinations, hint: `${stats.active} active` },
                { label: 'Inactive', value: stats.destinations - stats.active, hint: 'Hidden from websites' },
                { label: 'Countries', value: stats.countries, hint: 'Available to place destinations in' },
                { label: 'Regions', value: stats.regions, hint: 'States, provinces, emirates' },
            ]" :key="item.label" class="card px-4 py-3">
                <dt class="text-[12.5px] font-medium text-muted">{{ item.label }}</dt>
                <dd class="mt-1 flex items-baseline gap-2">
                    <span class="text-xl font-semibold tabular-nums tracking-tight text-ink">{{ item.value }}</span>
                    <span class="truncate text-xs text-muted">{{ item.hint }}</span>
                </dd>
            </div>
        </dl>

        <div class="card overflow-hidden">
            <GeoTabs current="destinations" :stats="stats" />

            <div class="flex flex-wrap items-center gap-2 border-b border-line px-5 py-3">
                <SearchInput v-model="table.filters.search" placeholder="Search name, slug or country…" />
                <Select v-model="table.filters.country" :options="countries" placeholder="All countries" class="w-48" size="sm" aria-label="Filter by country" />
                <Select v-model="table.filters.type" :options="types" placeholder="All types" class="w-40" size="sm" aria-label="Filter by type" />
                <Select v-model="table.filters.active" :options="[{ value: 'yes', label: 'Active' }, { value: 'no', label: 'Inactive' }]" placeholder="Any status" class="w-36" size="sm" aria-label="Filter by status" />
                <Button v-if="hasFilters" variant="ghost" size="sm" @click="table.reset()"><Undo2 class="size-3.5" /> Reset</Button>
                <Select v-model="table.filters.per_page" :options="[{ value: 15, label: '15 / page' }, { value: 25, label: '25 / page' }, { value: 50, label: '50 / page' }]" placeholder="15 / page" class="ml-auto w-32" size="sm" aria-label="Rows per page" />
            </div>

            <DataTable :rows="destinations.data" :columns="columns" :sort="table.filters.sort" :direction="table.filters.direction"
                       :selectable="canManage" v-model:selected="table.selected.value" @sort="table.sortBy">
                <template #bulk="{ ids }">
                    <Button size="xs" variant="secondary" @click="setActive(ids, true)"><CircleCheck class="size-3.5" /> Activate</Button>
                    <Button size="xs" variant="secondary" @click="deactivate(ids)"><CircleOff class="size-3.5" /> Deactivate</Button>
                </template>

                <template #cell-name="{ row }">
                    <Link :href="route('admin.destinations.edit', row.id)" class="group/link flex items-center gap-3">
                        <span class="inline-grid h-10 w-14 shrink-0 place-items-center overflow-hidden rounded-md bg-sunken text-faint ring-1 ring-line">
                            <img v-if="row.image" :src="row.image" alt="" loading="lazy" class="size-full object-cover" />
                            <ImageOff v-else class="size-4" aria-hidden="true" />
                        </span>
                        <span class="min-w-0">
                            <span class="flex items-center gap-1.5">
                                <span class="block truncate font-medium text-ink group-hover/link:underline">{{ row.name }}</span>
                                <Star v-if="row.is_featured" class="size-3.5 shrink-0 fill-brand-400 text-brand-500" aria-label="Featured" />
                            </span>
                            <span class="block truncate font-mono text-[11.5px] text-muted">{{ row.slug }}</span>
                        </span>
                    </Link>
                </template>
                <template #cell-type="{ row }"><Badge>{{ row.type_label }}</Badge></template>
                <template #cell-country="{ row }">
                    <span class="flex items-center gap-2">
                        <span v-if="row.iso2" class="inline-flex h-5 min-w-7 items-center justify-center rounded border border-line-strong bg-canvas px-1 font-mono text-[10.5px] font-medium text-body">{{ row.iso2 }}</span>
                        <span class="min-w-0">
                            <span class="block truncate text-ink">{{ row.country ?? '—' }}</span>
                            <span v-if="row.region || row.parent" class="block truncate text-xs text-muted">{{ [row.region, row.parent ? `in ${row.parent}` : null].filter(Boolean).join(' · ') }}</span>
                        </span>
                    </span>
                </template>
                <template #cell-packages_count="{ row }">
                    <Link v-if="row.packages_count" :href="route('admin.packages.index', { destination: row.id })" class="font-medium text-ink underline decoration-line-strong underline-offset-2 hover:decoration-ink">{{ row.packages_count }}</Link>
                    <span v-else class="text-muted">0</span>
                    <span v-if="row.packages_count && row.published_packages_count !== row.packages_count" class="block text-[11px] text-muted">{{ row.published_packages_count }} published</span>
                </template>
                <template #cell-websites_count="{ row }">
                    <span v-if="row.websites_count" class="inline-flex items-center gap-1 font-medium text-ink"><Globe class="size-3.5 text-muted" aria-hidden="true" /> {{ row.websites_count }}</span>
                    <span v-else class="text-muted">0</span>
                </template>
                <template #cell-is_active="{ row }"><StatusBadge :status="row.is_active ? 'active' : 'inactive'" /></template>

                <template #actions="{ row }">
                    <Dropdown>
                        <template #trigger>
                            <Button variant="ghost" size="sm" icon :aria-label="`Actions for ${row.name}`"><Ellipsis class="size-4" /></Button>
                        </template>
                        <DropdownItem :icon="Pencil" :href="route('admin.destinations.edit', row.id)">{{ canManage ? 'Edit destination' : 'View destination' }}</DropdownItem>
                        <DropdownItem :icon="Package" :href="route('admin.packages.index', { destination: row.id })">View packages</DropdownItem>
                        <template v-if="canManage">
                            <DropdownItem :icon="Plus" :href="route('admin.packages.create', { destination: row.id })">Add a package here</DropdownItem>
                            <DropdownItem separator />
                            <DropdownItem v-if="row.is_active" :icon="CircleOff" @select="deactivate([row.id])">Deactivate</DropdownItem>
                            <DropdownItem v-else :icon="CircleCheck" @select="setActive([row.id], true)">Activate</DropdownItem>
                            <DropdownItem :icon="Trash2" tone="danger" @select="destroy(row)">Delete</DropdownItem>
                        </template>
                    </Dropdown>
                </template>

                <template #empty>
                    <EmptyState :icon="MapPinned" :title="hasFilters ? 'No destinations match these filters' : 'No destinations yet'"
                                :description="hasFilters ? 'Try a different search or clear the filters.' : 'Add the first destination, then build packages for it.'">
                        <Button v-if="hasFilters" variant="secondary" @click="table.reset()">Clear filters</Button>
                        <Button v-else-if="canManage" variant="accent" :href="route('admin.destinations.create')"><Plus class="size-4" /> Add destination</Button>
                    </EmptyState>
                </template>
            </DataTable>

            <div class="border-t border-line"><Pagination :meta="destinations" :only="['destinations', 'filters']" /></div>
        </div>
    </AdminLayout>
</template>
