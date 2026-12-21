<script setup lang="ts">
/**
 * Master Travel Packages: the shared catalogue every agency website sells from.
 * Server-driven search / filters / sorting / pagination, bulk status changes and per-row actions.
 */
import { Link, router } from '@inertiajs/vue3';
import { Archive, Copy, Ellipsis, Globe, ImageOff, Package, Pencil, Plus, Rocket, Star, Trash2, Undo2 } from '@lucide/vue';
import { computed } from 'vue';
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
import Tabs from '@/Components/ui/Tabs.vue';
import { useConfirm } from '@/composables/useConfirm';
import { usePermissions } from '@/composables/usePermissions';
import { useTable } from '@/composables/useTable';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { route } from '@/lib/route';
import { formatDate } from '@/lib/utils';
import type { Option, Paginated, TableFilters } from '@/types';

interface PackageRow {
    id: number;
    title: string;
    slug: string;
    destination: string | null;
    category: string | null;
    city: string | null;
    duration: string;
    duration_days: number;
    starting_price: number | null;
    price_formatted: string | null;
    pricing_label: string;
    is_sample_pricing: boolean;
    is_featured: boolean;
    status: string;
    sort_order: number;
    cover: string | null;
    websites_count: number;
    itineraries_count: number;
    updated_at: string | null;
}

interface Filters extends TableFilters {
    destination: string | null;
    category: string | null;
    status: string | null;
    featured: string | null;
}

const props = defineProps<{
    packages: Paginated<PackageRow>;
    filters: Filters;
    statuses: Option<string>[];
    destinations: Option<number>[];
    categories: Option<number>[];
    counts: Record<string, number>;
}>();

const { can } = usePermissions();
const confirm = useConfirm();
const canManage = computed(() => can('catalog.manage'));
const table = useTable<Filters>(route('admin.packages.index'), props.filters, { only: ['packages', 'filters', 'counts'] });

const columns: Column[] = [
    { key: 'title', label: 'Package', sortable: true },
    { key: 'destination', label: 'Destination' },
    { key: 'duration_days', label: 'Duration', sortable: true },
    { key: 'starting_price', label: 'From', sortable: true, align: 'right' },
    { key: 'status', label: 'Status', sortable: true },
    { key: 'websites_count', label: 'Used by', sortable: true },
    { key: 'updated_at', label: 'Updated', sortable: true },
];

const statusTabs = computed(() => {
    const total = Object.values(props.counts).reduce((sum, count) => sum + Number(count), 0);
    return [
        { value: '', label: 'All', count: total - Number(props.counts.archived ?? 0) },
        ...props.statuses.map((status) => ({ value: status.value, label: status.label, count: Number(props.counts[status.value] ?? 0) })),
    ];
});
const activeStatus = computed({
    get: () => table.filters.status ?? '',
    set: (value: string) => (table.filters.status = value || null),
});
const hasFilters = computed(() => Boolean(table.filters.search || table.filters.status || table.filters.destination || table.filters.category || table.filters.featured));

const websites = (count: number): string => `${count} ${count === 1 ? 'website' : 'websites'}`;

function setStatus(row: PackageRow, status: string): void {
    router.patch(route('admin.packages.status', row.id), { status }, { preserveScroll: true });
}

async function unpublish(row: PackageRow, status: 'draft' | 'archived'): Promise<void> {
    const verb = status === 'archived' ? 'Archive' : 'Unpublish';

    // Taking a package offline affects live websites, so say exactly how many.
    if (row.status === 'published' && row.websites_count > 0 || status === 'archived') {
        const ok = await confirm({
            title: `${verb} “${row.title}”?`,
            message: row.websites_count > 0
                ? `It is used by ${websites(row.websites_count)} and will disappear from ${row.websites_count === 1 ? 'it' : 'them'} immediately. Assignments and agency overrides are kept, so publishing it again restores it everywhere.`
                : 'Archived packages leave the default list and cannot be assigned to websites. You can restore it at any time.',
            confirmLabel: `${verb} package`,
            tone: 'danger',
        });
        if (!ok) return;
    }

    setStatus(row, status);
}

function duplicate(row: PackageRow): void {
    router.post(route('admin.packages.duplicate', row.id));
}

async function destroy(row: PackageRow): Promise<void> {
    if (row.websites_count > 0) {
        const ok = await confirm({
            title: `“${row.title}” is in use`,
            message: `${websites(row.websites_count)} ${row.websites_count === 1 ? 'sells' : 'sell'} this package, so it cannot be deleted. Archive it instead to hide it everywhere while keeping every assignment — or remove it from those websites first.`,
            confirmLabel: 'Archive instead',
            tone: 'danger',
        });
        if (ok) setStatus(row, 'archived');
        return;
    }

    const ok = await confirm({
        title: `Delete “${row.title}”?`,
        message: 'The package, its itinerary and gallery are removed from the master catalogue. This cannot be undone from the dashboard.',
        confirmLabel: 'Delete package',
        tone: 'danger',
    });
    if (ok) router.delete(route('admin.packages.destroy', row.id), { preserveScroll: true });
}

async function bulk(action: 'publish' | 'draft' | 'archive', ids: number[]): Promise<void> {
    const labels = { publish: 'Publish', draft: 'Move to draft', archive: 'Archive' };
    const selected = props.packages.data.filter((row) => ids.includes(row.id));
    const live = selected.filter((row) => row.status === 'published' && row.websites_count > 0).length;

    if (action !== 'publish') {
        const ok = await confirm({
            title: `${labels[action]} ${ids.length} ${ids.length === 1 ? 'package' : 'packages'}?`,
            message: live
                ? `${live} of them ${live === 1 ? 'is' : 'are'} live on agency websites and will disappear from those sites immediately. Assignments are kept.`
                : 'You can change the status again at any time.',
            confirmLabel: labels[action],
            tone: 'danger',
        });
        if (!ok) return;
    }

    router.post(route('admin.packages.bulk'), { action, ids }, { preserveScroll: true, onSuccess: () => (table.selected.value = []) });
}
</script>

<template>
    <AdminLayout title="Master Travel Packages" :breadcrumbs="[{ label: 'Master Travel Packages' }]">
        <PageHeader title="Master Travel Packages" description="One shared catalogue. Each package is edited here once and referenced by every agency website that sells it — never copied.">
            <template #actions>
                <Button v-if="canManage" variant="accent" :href="route('admin.packages.create')"><Plus class="size-4" /> New package</Button>
            </template>
        </PageHeader>

        <div class="card overflow-hidden">
            <Tabs v-model="activeStatus" :tabs="statusTabs" class="px-5 pt-3" />

            <div class="flex flex-wrap items-center gap-2 border-b border-line px-5 py-3">
                <SearchInput v-model="table.filters.search" placeholder="Search title, city or slug…" />
                <Select v-model="table.filters.destination" :options="destinations" placeholder="All destinations" class="w-48" size="sm" aria-label="Filter by destination" />
                <Select v-model="table.filters.category" :options="categories" placeholder="All categories" class="w-44" size="sm" aria-label="Filter by category" />
                <Select v-model="table.filters.featured" :options="[{ value: 'yes', label: 'Featured only' }, { value: 'no', label: 'Not featured' }]" placeholder="Featured: any" class="w-40" size="sm" aria-label="Filter by featured" />
                <Button v-if="hasFilters" variant="ghost" size="sm" @click="table.reset()"><Undo2 class="size-3.5" /> Reset</Button>
                <Select v-model="table.filters.per_page" :options="[{ value: 15, label: '15 / page' }, { value: 25, label: '25 / page' }, { value: 50, label: '50 / page' }]" placeholder="15 / page" class="ml-auto w-32" size="sm" aria-label="Rows per page" />
            </div>

            <DataTable :rows="packages.data" :columns="columns" :sort="table.filters.sort" :direction="table.filters.direction"
                       :selectable="canManage" v-model:selected="table.selected.value" @sort="table.sortBy">
                <template #bulk="{ ids }">
                    <Button size="xs" variant="secondary" @click="bulk('publish', ids)"><Rocket class="size-3.5" /> Publish</Button>
                    <Button size="xs" variant="secondary" @click="bulk('draft', ids)">Move to draft</Button>
                    <Button size="xs" variant="secondary" @click="bulk('archive', ids)"><Archive class="size-3.5" /> Archive</Button>
                </template>

                <template #cell-title="{ row }">
                    <Link :href="route('admin.packages.edit', row.id)" class="group/link flex items-center gap-3">
                        <span class="inline-grid h-10 w-14 shrink-0 place-items-center overflow-hidden rounded-md bg-sunken text-faint ring-1 ring-line">
                            <img v-if="row.cover" :src="row.cover" alt="" loading="lazy" class="size-full object-cover" />
                            <ImageOff v-else class="size-4" aria-hidden="true" />
                        </span>
                        <span class="min-w-0">
                            <span class="flex items-center gap-1.5">
                                <span class="block max-w-[22rem] truncate font-medium text-ink group-hover/link:underline">{{ row.title }}</span>
                                <Star v-if="row.is_featured" class="size-3.5 shrink-0 fill-brand-400 text-brand-500" aria-label="Featured" />
                            </span>
                            <span class="block truncate text-xs text-muted">{{ [row.category, row.city].filter(Boolean).join(' · ') || row.slug }}</span>
                        </span>
                    </Link>
                </template>
                <template #cell-destination="{ row }">{{ row.destination ?? '—' }}</template>
                <template #cell-duration_days="{ row }">
                    <span class="whitespace-nowrap">{{ row.duration }}</span>
                    <span v-if="!row.itineraries_count" class="block text-xs text-warning">No itinerary</span>
                </template>
                <template #cell-starting_price="{ row }">
                    <template v-if="row.price_formatted">
                        <span class="font-medium text-ink">{{ row.price_formatted }}</span>
                        <span v-if="row.is_sample_pricing" class="block text-[11px] text-muted">sample</span>
                    </template>
                    <span v-else class="text-muted">On request</span>
                </template>
                <template #cell-status="{ row }"><StatusBadge :status="row.status" /></template>
                <template #cell-websites_count="{ row }">
                    <Badge v-if="row.websites_count" tone="info"><Globe class="size-3" aria-hidden="true" /> {{ websites(row.websites_count) }}</Badge>
                    <span v-else class="text-muted">Not assigned</span>
                </template>
                <template #cell-updated_at="{ row }"><span class="whitespace-nowrap">{{ formatDate(row.updated_at) }}</span></template>

                <template #actions="{ row }">
                    <Dropdown>
                        <template #trigger>
                            <Button variant="ghost" size="sm" icon :aria-label="`Actions for ${row.title}`"><Ellipsis class="size-4" /></Button>
                        </template>
                        <DropdownItem :icon="Pencil" :href="route('admin.packages.edit', row.id)">{{ canManage ? 'Edit package' : 'View package' }}</DropdownItem>
                        <template v-if="canManage">
                            <DropdownItem :icon="Copy" @select="duplicate(row)">Duplicate as draft</DropdownItem>
                            <DropdownItem separator />
                            <DropdownItem v-if="row.status !== 'published'" :icon="Rocket" @select="setStatus(row, 'published')">Publish</DropdownItem>
                            <DropdownItem v-if="row.status === 'published'" :icon="Undo2" @select="unpublish(row, 'draft')">Unpublish (draft)</DropdownItem>
                            <DropdownItem v-if="row.status === 'archived'" :icon="Undo2" @select="setStatus(row, 'draft')">Restore to draft</DropdownItem>
                            <DropdownItem v-else :icon="Archive" @select="unpublish(row, 'archived')">Archive</DropdownItem>
                            <DropdownItem :icon="Trash2" tone="danger" @select="destroy(row)">Delete</DropdownItem>
                        </template>
                    </Dropdown>
                </template>

                <template #empty>
                    <EmptyState :icon="Package" :title="hasFilters ? 'No packages match these filters' : 'No packages yet'"
                                :description="hasFilters ? 'Try a different search or clear the filters.' : 'Create the first master package. Agency websites can sell it as soon as it is published.'">
                        <Button v-if="hasFilters" variant="secondary" @click="table.reset()">Clear filters</Button>
                        <Button v-else-if="canManage" variant="accent" :href="route('admin.packages.create')"><Plus class="size-4" /> New package</Button>
                    </EmptyState>
                </template>
            </DataTable>

            <div class="border-t border-line"><Pagination :meta="packages" :only="['packages', 'filters']" /></div>
        </div>
    </AdminLayout>
</template>
