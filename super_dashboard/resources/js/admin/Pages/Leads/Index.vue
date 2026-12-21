<script setup lang="ts">
/**
 * Lead Management: the sales pipeline across every agency the user may see.
 * Table view (search / filters / sorting / pagination / bulk status + assign) and a board view by status.
 * The CSV export always honours the filters that are active on screen.
 */
import { Link, router } from '@inertiajs/vue3';
import { ArrowRightLeft, ChevronDown, Download, Ellipsis, Eye, FilePlus2, Inbox, Kanban, List, Undo2, UserCheck, UserMinus, Users } from '@lucide/vue';
import { computed } from 'vue';
import DateRange from '@/Components/sales/DateRange.vue';
import LeadBoard, { type BoardColumn } from '@/Components/sales/LeadBoard.vue';
import Avatar from '@/Components/ui/Avatar.vue';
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
import { usePermissions } from '@/composables/usePermissions';
import { useTable } from '@/composables/useTable';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { hasRoute, route } from '@/lib/route';
import { formatDate, formatDateTime, timeAgo } from '@/lib/utils';
import type { Option, Paginated, TableFilters } from '@/types';

interface LeadRow {
    id: number;
    name: string;
    email: string | null;
    phone: string | null;
    status: string;
    agency: { id: number; name: string } | null;
    assignee: { id: number; name: string } | null;
    package: string | null;
    destination: string | null;
    travel_date: string | null;
    travellers: number;
    inquiries_count: number;
    quotations_count: number;
    created_at: string;
    last_activity_at: string | null;
}

interface Filters extends TableFilters {
    agency: string | null;
    status: string | null;
    assignee: string | null;
    from: string | null;
    to: string | null;
    view: string | null;
}

const props = defineProps<{
    leads: Paginated<LeadRow>;
    filters: Filters;
    statuses: Option<string>[];
    counts: Record<string, number>;
    agencies: Option<number>[];
    assignees: Option<number>[];
    board: BoardColumn[] | null;
    boardLimit: number;
}>();

const ONLY = ['leads', 'filters', 'counts', 'board'];

const { can } = usePermissions();
const table = useTable<Filters>(route('admin.leads.index'), props.filters, { only: ONLY });

const canManage = computed(() => can('leads.manage'));
const isBoard = computed(() => table.filters.view === 'board');

const agencyOptions = computed(() => props.agencies.map((agency) => ({ value: String(agency.value), label: agency.label })));
const assigneeOptions = computed(() => [{ value: 'unassigned', label: 'Unassigned' }, ...props.assignees.map((user) => ({ value: String(user.value), label: user.label }))]);

const columns: Column[] = [
    { key: 'name', label: 'Lead', sortable: true },
    { key: 'status', label: 'Status', sortable: true },
    { key: 'agency', label: 'Agency' },
    { key: 'package', label: 'Interested in' },
    { key: 'travel_date', label: 'Travel date', sortable: true },
    { key: 'assignee', label: 'Assigned to' },
    { key: 'last_activity_at', label: 'Last activity', sortable: true },
    { key: 'created_at', label: 'Created', sortable: true, hideOnMobile: true },
];

const total = computed(() => Object.values(props.counts).reduce((sum, count) => sum + Number(count), 0));
const statusTabs = computed(() => [
    { value: '', label: 'All', count: total.value },
    ...props.statuses.map((status) => ({ value: status.value, label: status.label, count: Number(props.counts[status.value] ?? 0) })),
]);
const activeStatus = computed({
    get: () => table.filters.status ?? '',
    set: (value: string) => (table.filters.status = value || null),
});
const hasFilters = computed(() => Boolean(table.filters.search || table.filters.agency || table.filters.status || table.filters.assignee || table.filters.from || table.filters.to));

/** The export link carries exactly the filters shown on screen. */
const exportUrl = computed(() => {
    const query: Record<string, string> = {};
    (['search', 'agency', 'status', 'assignee', 'from', 'to'] as const).forEach((key) => {
        const value = table.filters[key];
        if (value !== null && value !== undefined && value !== '') query[key] = String(value);
    });
    return route('admin.leads.export', query);
});

function setView(view: 'table' | 'board'): void {
    table.filters.view = view === 'board' ? 'board' : null;
}

function resetFilters(): void {
    const view = table.filters.view;
    table.reset();
    table.filters.view = view;
}

function setStatus(lead: LeadRow, status: string): void {
    router.patch(route('admin.leads.status', lead.id), { status }, { preserveScroll: true });
}

function bulkStatus(ids: number[], status: string): void {
    router.post(route('admin.leads.bulk'), { action: 'status', ids, status }, { preserveScroll: true, onSuccess: () => (table.selected.value = []) });
}

function bulkAssign(ids: number[], assignedTo: number | null): void {
    router.post(route('admin.leads.bulk'), { action: 'assign', ids, assigned_to: assignedTo }, { preserveScroll: true, onSuccess: () => (table.selected.value = []) });
}
</script>

<template>
    <AdminLayout title="Lead Management" :breadcrumbs="[{ label: 'Lead Management' }]">
        <PageHeader title="Lead Management" description="Everyone who contacted one of your agencies, from first inquiry to booking. Assign leads, track every step and follow up on time.">
            <template #actions>
                <div class="inline-flex rounded-md bg-sunken p-0.5 text-[12.5px] font-medium" role="group" aria-label="View">
                    <button type="button" class="inline-flex items-center gap-1.5 rounded-[5px] px-2.5 py-1.5 transition" :class="!isBoard ? 'bg-surface text-ink shadow-card' : 'text-muted hover:text-ink'" :aria-pressed="!isBoard" @click="setView('table')">
                        <List class="size-3.5" aria-hidden="true" /> Table
                    </button>
                    <button type="button" class="inline-flex items-center gap-1.5 rounded-[5px] px-2.5 py-1.5 transition" :class="isBoard ? 'bg-surface text-ink shadow-card' : 'text-muted hover:text-ink'" :aria-pressed="isBoard" @click="setView('board')">
                        <Kanban class="size-3.5" aria-hidden="true" /> Board
                    </button>
                </div>
                <Button v-if="hasRoute('admin.inquiries.index')" variant="secondary" :href="route('admin.inquiries.index')"><Inbox class="size-4" /> Inquiries</Button>
                <Button v-if="can('leads.export')" variant="secondary" :href="exportUrl" external download><Download class="size-4" /> Export CSV</Button>
            </template>
        </PageHeader>

        <div class="card overflow-hidden">
            <Tabs v-if="!isBoard" v-model="activeStatus" :tabs="statusTabs" class="px-5 pt-3" />

            <div class="flex flex-wrap items-center gap-2 border-b border-line px-5 py-3">
                <SearchInput v-model="table.filters.search" placeholder="Search name, e-mail or phone…" class="sm:w-64" />
                <Select v-if="agencies.length > 1" v-model="table.filters.agency" :options="agencyOptions" placeholder="All agencies" class="w-44" size="sm" aria-label="Filter by agency" />
                <Select v-model="table.filters.assignee" :options="assigneeOptions" placeholder="Anyone" class="w-40" size="sm" aria-label="Filter by assignee" />
                <DateRange v-model:from="table.filters.from" v-model:to="table.filters.to" label="Created" />
                <Button v-if="hasFilters" variant="ghost" size="sm" @click="resetFilters"><Undo2 class="size-3.5" /> Reset</Button>
                <Select v-if="!isBoard" v-model="table.filters.per_page" :options="[{ value: 15, label: '15 / page' }, { value: 25, label: '25 / page' }, { value: 50, label: '50 / page' }]" placeholder="15 / page" class="ml-auto w-[7.25rem]" size="sm" aria-label="Rows per page" />
                <p v-else class="ml-auto text-[13px] text-muted">{{ total }} {{ total === 1 ? 'lead' : 'leads' }}</p>
            </div>

            <!-- Board view -->
            <LeadBoard v-if="isBoard && board" :columns="board" :counts="counts" :statuses="statuses" :limit="boardLimit" :can-manage="canManage" />

            <!-- Table view -->
            <template v-else>
                <DataTable :rows="leads.data" :columns="columns" :sort="table.filters.sort" :direction="table.filters.direction"
                           :selectable="canManage" v-model:selected="table.selected.value" @sort="table.sortBy">
                    <template #bulk="{ ids }">
                        <Dropdown align="start">
                            <template #trigger>
                                <Button size="xs" variant="secondary"><ArrowRightLeft class="size-3.5" /> Set status <ChevronDown class="size-3" /></Button>
                            </template>
                            <DropdownItem v-for="status in statuses" :key="status.value" @select="bulkStatus(ids, status.value)">{{ status.label }}</DropdownItem>
                        </Dropdown>
                        <Dropdown align="start" width="min-w-56">
                            <template #trigger>
                                <Button size="xs" variant="secondary"><UserCheck class="size-3.5" /> Assign to <ChevronDown class="size-3" /></Button>
                            </template>
                            <DropdownItem v-for="user in assignees" :key="user.value" @select="bulkAssign(ids, user.value)">{{ user.label }}</DropdownItem>
                            <DropdownItem v-if="assignees.length" separator />
                            <DropdownItem :icon="UserMinus" @select="bulkAssign(ids, null)">Remove assignment</DropdownItem>
                        </Dropdown>
                    </template>

                    <template #cell-name="{ row }">
                        <Link :href="route('admin.leads.show', row.id)" class="group/link flex items-center gap-3">
                            <Avatar :name="row.name" />
                            <span class="min-w-0">
                                <span class="block truncate font-medium text-ink group-hover/link:underline">{{ row.name }}</span>
                                <span class="block truncate text-[12px] font-normal text-muted">{{ row.email ?? row.phone ?? 'No contact details' }}</span>
                            </span>
                        </Link>
                    </template>
                    <template #cell-status="{ row }"><StatusBadge :status="row.status" /></template>
                    <template #cell-agency="{ row }"><span class="whitespace-nowrap">{{ row.agency?.name ?? '—' }}</span></template>
                    <template #cell-package="{ row }"><span class="line-clamp-1 max-w-52">{{ row.package ?? row.destination ?? '—' }}</span></template>
                    <template #cell-travel_date="{ row }">
                        <span class="whitespace-nowrap">{{ formatDate(row.travel_date) }}</span>
                        <span v-if="row.travellers" class="block text-[11.5px] text-muted">{{ row.travellers }} {{ row.travellers === 1 ? 'traveller' : 'travellers' }}</span>
                    </template>
                    <template #cell-assignee="{ row }">
                        <span v-if="row.assignee" class="inline-flex max-w-40 items-center gap-2"><Avatar :name="row.assignee.name" size="sm" /><span class="truncate">{{ row.assignee.name }}</span></span>
                        <span v-else class="text-faint">Unassigned</span>
                    </template>
                    <template #cell-last_activity_at="{ row }">
                        <time v-if="row.last_activity_at" :datetime="row.last_activity_at" :title="formatDateTime(row.last_activity_at)" class="whitespace-nowrap">{{ timeAgo(row.last_activity_at) }}</time>
                        <span v-else>—</span>
                    </template>
                    <template #cell-created_at="{ row }"><span class="whitespace-nowrap">{{ formatDate(row.created_at) }}</span></template>

                    <template #actions="{ row }">
                        <Dropdown>
                            <template #trigger>
                                <Button variant="ghost" size="sm" icon :aria-label="`Actions for ${row.name}`"><Ellipsis class="size-4" /></Button>
                            </template>
                            <DropdownItem :icon="Eye" :href="route('admin.leads.show', row.id)">Open lead</DropdownItem>
                            <DropdownItem v-if="can('quotations.manage') && hasRoute('admin.quotations.create')" :icon="FilePlus2" :href="route('admin.quotations.create', { lead: row.id })">Create quotation</DropdownItem>
                            <template v-if="canManage">
                                <DropdownItem separator />
                                <DropdownItem v-for="status in statuses.filter((s) => s.value !== row.status)" :key="status.value" @select="setStatus(row, status.value)">Mark as {{ status.label.toLowerCase() }}</DropdownItem>
                            </template>
                        </Dropdown>
                    </template>

                    <template #empty>
                        <EmptyState :icon="Users" :title="hasFilters ? 'No leads match these filters' : 'No leads yet'"
                                    :description="hasFilters ? 'Try a different search or clear the filters.' : 'A lead is created automatically the first time a visitor sends an inquiry through an agency website.'">
                            <Button v-if="hasFilters" variant="secondary" @click="resetFilters">Clear filters</Button>
                        </EmptyState>
                    </template>
                </DataTable>

                <div class="border-t border-line"><Pagination :meta="leads" :only="ONLY" /></div>
            </template>
        </div>
    </AdminLayout>
</template>
