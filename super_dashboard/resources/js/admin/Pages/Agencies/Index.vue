<script setup lang="ts">
/**
 * Reference implementation of a management table page:
 * server-driven search / filters / sorting / pagination, bulk actions and per-row actions.
 */
import { Link, router } from '@inertiajs/vue3';
import { Archive, ArrowUpRight, Copy, Ellipsis, Eye, FileUp, Globe, Pause, Pencil, Rocket, Sparkles, Trash2, Undo2 } from '@lucide/vue';
import { computed } from 'vue';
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
import { hasRoute, route } from '@/lib/route';
import { formatDate, formatNumber } from '@/lib/utils';
import type { Option, Paginated, TableFilters } from '@/types';

interface AgencyRow {
    id: number;
    name: string;
    slug: string;
    status: string;
    is_demo: boolean;
    host: string | null;
    url: string | null;
    theme: string | null;
    logo: string | null;
    tokens: Record<string, string>;
    destinations: string[];
    packages_count: number;
    leads_count: number;
    views_30d: number;
    created_at: string;
    published_at: string | null;
}

interface Filters extends TableFilters {
    status: string | null;
    theme: string | null;
    destination: string | null;
}

const props = defineProps<{
    agencies: Paginated<AgencyRow>;
    filters: Filters;
    statuses: Option<string>[];
    themes: Option<number>[];
    destinations: Option<number>[];
    counts: Record<string, number>;
}>();

const { can } = usePermissions();
const confirm = useConfirm();
const table = useTable<Filters>(route('admin.agencies.index'), props.filters, { only: ['agencies', 'filters', 'counts'] });

const columns: Column[] = [
    { key: 'name', label: 'Website', sortable: true },
    { key: 'status', label: 'Status', sortable: true },
    { key: 'theme', label: 'Theme' },
    { key: 'destinations', label: 'Destinations' },
    { key: 'packages_count', label: 'Packages', sortable: true, align: 'right' },
    { key: 'leads_count', label: 'Leads', sortable: true, align: 'right' },
    { key: 'views_30d', label: 'Views (30d)', sortable: true, align: 'right' },
    { key: 'created_at', label: 'Created', sortable: true },
];

const total = computed(() => Object.values(props.counts).reduce((sum, count) => sum + Number(count), 0));
const statusTabs = computed(() => [
    { value: '', label: 'All', count: total.value - Number(props.counts.archived ?? 0) },
    ...props.statuses.map((status) => ({ value: status.value, label: status.label, count: Number(props.counts[status.value] ?? 0) })),
]);
const activeStatus = computed({
    get: () => table.filters.status ?? '',
    set: (value: string) => (table.filters.status = value || null),
});
const hasFilters = computed(() => Boolean(table.filters.search || table.filters.status || table.filters.theme || table.filters.destination));

function setStatus(agency: AgencyRow, status: string): void {
    router.patch(route('admin.agencies.status', agency.id), { status }, { preserveScroll: true });
}

async function archive(agency: AgencyRow): Promise<void> {
    const ok = await confirm({
        title: `Archive ${agency.name}?`,
        message: 'The website will stop being served and disappear from the default list. Its content, packages and leads are kept and it can be restored later.',
        confirmLabel: 'Archive website',
        tone: 'danger',
    });
    if (ok) setStatus(agency, 'archived');
}

async function destroy(agency: AgencyRow): Promise<void> {
    const ok = await confirm({
        title: `Delete ${agency.name}?`,
        message: 'This removes the website and releases its subdomain. Leads and quotations are retained for your records but the site can no longer be restored from the dashboard.',
        confirmLabel: 'Delete website',
        tone: 'danger',
        requireText: agency.slug,
    });
    if (ok) router.delete(route('admin.agencies.destroy', agency.id), { preserveScroll: true });
}

async function bulk(action: string, ids: number[]): Promise<void> {
    const labels: Record<string, string> = { publish: 'Publish', draft: 'Move to draft', suspend: 'Suspend', archive: 'Archive', delete: 'Delete' };
    const destructive = ['archive', 'delete', 'suspend'].includes(action);

    if (destructive) {
        const ok = await confirm({
            title: `${labels[action]} ${ids.length} ${ids.length === 1 ? 'website' : 'websites'}?`,
            message: action === 'delete' ? 'Only archived websites are deleted; others are skipped.' : 'You can change the status again at any time.',
            confirmLabel: labels[action],
            tone: 'danger',
        });
        if (!ok) return;
    }

    router.post(route('admin.agencies.bulk'), { action, ids }, { preserveScroll: true, onSuccess: () => (table.selected.value = []) });
}
</script>

<template>
    <AdminLayout title="All Agency Websites" :breadcrumbs="[{ label: 'All Agency Websites' }]">
        <PageHeader title="All Agency Websites" description="Every website served by this platform. Each one has its own brand, theme, domain and leads — and shares the master package catalogue.">
            <template #actions>
                <Button v-if="can('agencies.create') && hasRoute('admin.agencies.import')" variant="secondary" :href="route('admin.agencies.import')"><FileUp class="size-4" /> Bulk import</Button>
                <Button v-if="can('agencies.create') && hasRoute('admin.wizard.create')" variant="accent" :href="route('admin.wizard.create')"><Sparkles class="size-4" /> Create website</Button>
            </template>
        </PageHeader>

        <div class="card overflow-hidden">
            <Tabs v-model="activeStatus" :tabs="statusTabs" class="px-5 pt-3" />

            <div class="flex flex-wrap items-center gap-2 border-b border-line px-5 py-3">
                <SearchInput v-model="table.filters.search" placeholder="Search name, domain or e-mail…" />
                <Select v-model="table.filters.theme" :options="themes" placeholder="All themes" class="w-44" size="sm" aria-label="Filter by theme" />
                <Select v-model="table.filters.destination" :options="destinations" placeholder="All destinations" class="w-48" size="sm" aria-label="Filter by destination" />
                <Button v-if="hasFilters" variant="ghost" size="sm" @click="table.reset()"><Undo2 class="size-3.5" /> Reset</Button>
                <Select v-model="table.filters.per_page" :options="[{ value: 15, label: '15 / page' }, { value: 25, label: '25 / page' }, { value: 50, label: '50 / page' }]" placeholder="15 / page" class="ml-auto w-32" size="sm" aria-label="Rows per page" />
            </div>

            <DataTable :rows="agencies.data" :columns="columns" :sort="table.filters.sort" :direction="table.filters.direction"
                       :selectable="can('agencies.publish')" v-model:selected="table.selected.value" @sort="table.sortBy">
                <template #bulk="{ ids }">
                    <Button size="xs" variant="secondary" @click="bulk('publish', ids)"><Rocket class="size-3.5" /> Publish</Button>
                    <Button size="xs" variant="secondary" @click="bulk('draft', ids)">Move to draft</Button>
                    <Button size="xs" variant="secondary" @click="bulk('suspend', ids)"><Pause class="size-3.5" /> Suspend</Button>
                    <Button size="xs" variant="secondary" @click="bulk('archive', ids)"><Archive class="size-3.5" /> Archive</Button>
                    <Button v-if="can('agencies.delete')" size="xs" variant="danger" @click="bulk('delete', ids)"><Trash2 class="size-3.5" /> Delete</Button>
                </template>

                <template #cell-name="{ row }">
                    <Link :href="route('admin.agencies.show', row.id)" class="group/link flex items-center gap-3">
                        <span class="inline-grid size-9 shrink-0 place-items-center overflow-hidden rounded-lg ring-1 ring-line" :style="{ background: row.tokens.header }">
                            <img v-if="row.logo" :src="row.logo" alt="" class="size-full object-cover" />
                            <span v-else class="text-sm font-semibold" :style="{ color: row.tokens.accent }">{{ row.name.charAt(0) }}</span>
                        </span>
                        <span class="min-w-0">
                            <span class="block truncate font-medium text-ink group-hover/link:underline">{{ row.name }}</span>
                            <span class="block truncate font-mono text-[11.5px] text-muted">{{ row.host ?? '—' }}</span>
                        </span>
                    </Link>
                </template>
                <template #cell-status="{ row }">
                    <StatusBadge :status="row.status" />
                </template>
                <template #cell-theme="{ row }">
                    <span class="inline-flex items-center gap-2">
                        <span class="flex -space-x-1" aria-hidden="true">
                            <span v-for="key in ['primary', 'accent', 'secondary']" :key="key" class="size-3.5 rounded-full ring-2 ring-surface" :style="{ background: row.tokens[key] }" />
                        </span>
                        {{ row.theme }}
                    </span>
                </template>
                <template #cell-destinations="{ row }">
                    <span class="line-clamp-1 max-w-48">{{ row.destinations.join(', ') || '—' }}</span>
                </template>
                <template #cell-views_30d="{ row }">{{ formatNumber(row.views_30d) }}</template>
                <template #cell-created_at="{ row }">{{ formatDate(row.created_at) }}</template>

                <template #actions="{ row }">
                    <Dropdown>
                        <template #trigger>
                            <Button variant="ghost" size="sm" icon :aria-label="`Actions for ${row.name}`"><Ellipsis class="size-4" /></Button>
                        </template>
                        <DropdownItem :icon="Eye" :href="route('admin.agencies.show', row.id)">Open overview</DropdownItem>
                        <DropdownItem v-if="row.status === 'published' && row.url" :icon="ArrowUpRight" :href="row.url" external>View website</DropdownItem>
                        <DropdownItem v-if="can('agencies.update')" :icon="Pencil" :href="route('admin.agencies.edit', row.id)">Edit details</DropdownItem>
                        <DropdownItem v-if="can('agencies.create') && hasRoute('admin.agencies.clone')" :icon="Copy" :href="route('admin.agencies.clone', row.id)">Duplicate website</DropdownItem>
                        <template v-if="can('agencies.publish')">
                            <DropdownItem separator />
                            <DropdownItem v-if="row.status !== 'published'" :icon="Rocket" @select="setStatus(row, 'published')">Publish</DropdownItem>
                            <DropdownItem v-if="row.status === 'published'" :icon="Undo2" @select="setStatus(row, 'draft')">Unpublish (draft)</DropdownItem>
                            <DropdownItem v-if="row.status === 'published'" :icon="Pause" @select="setStatus(row, 'suspended')">Suspend</DropdownItem>
                            <DropdownItem v-if="row.status === 'archived'" :icon="Undo2" @select="setStatus(row, 'draft')">Restore to draft</DropdownItem>
                            <DropdownItem v-else :icon="Archive" tone="danger" @select="archive(row)">Archive</DropdownItem>
                        </template>
                        <DropdownItem v-if="can('agencies.delete') && row.status === 'archived'" :icon="Trash2" tone="danger" @select="destroy(row)">Delete</DropdownItem>
                    </Dropdown>
                </template>

                <template #empty>
                    <EmptyState :icon="Globe" :title="hasFilters ? 'No websites match these filters' : 'No agency websites yet'"
                                :description="hasFilters ? 'Try a different search or clear the filters.' : 'Create your first agency website — it takes a couple of minutes.'">
                        <Button v-if="hasFilters" variant="secondary" @click="table.reset()">Clear filters</Button>
                        <Button v-else-if="can('agencies.create') && hasRoute('admin.wizard.create')" variant="accent" :href="route('admin.wizard.create')"><Sparkles class="size-4" /> Create website</Button>
                    </EmptyState>
                </template>
            </DataTable>

            <div class="border-t border-line"><Pagination :meta="agencies" :only="['agencies', 'filters']" /></div>
        </div>
    </AdminLayout>
</template>
