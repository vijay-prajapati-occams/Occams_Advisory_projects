<script setup lang="ts">
/**
 * Audit Logs: read-only trail of dashboard activity with search, filters, sorting, a detail drawer
 * showing the stored before → after values, and a CSV export of the filtered set.
 */
import { ArrowRight, Download, ShieldCheck, Undo2 } from '@lucide/vue';
import { computed, ref } from 'vue';
import Avatar from '@/Components/ui/Avatar.vue';
import Badge, { type BadgeTone } from '@/Components/ui/Badge.vue';
import Button from '@/Components/ui/Button.vue';
import DataTable, { type Column } from '@/Components/ui/DataTable.vue';
import Drawer from '@/Components/ui/Drawer.vue';
import EmptyState from '@/Components/ui/EmptyState.vue';
import PageHeader from '@/Components/ui/PageHeader.vue';
import Pagination from '@/Components/ui/Pagination.vue';
import SearchInput from '@/Components/ui/SearchInput.vue';
import Select from '@/Components/ui/Select.vue';
import { useTable } from '@/composables/useTable';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { route } from '@/lib/route';
import { formatDate, formatDateTime, formatNumber, timeAgo } from '@/lib/utils';
import type { Option, Paginated, TableFilters } from '@/types';

interface Change {
    field: string;
    from: unknown;
    to: unknown;
}

interface LogRow {
    id: number;
    action: string;
    group: string;
    description: string;
    user: { id: number; name: string; email: string } | null;
    agency: { id: number; name: string } | null;
    subject: string | null;
    changes: Change[];
    ip_address: string | null;
    user_agent: string | null;
    created_at: string | null;
}

interface Filters extends TableFilters {
    user: string | null;
    agency: string | null;
    group: string | null;
    from: string | null;
    to: string | null;
}

const props = defineProps<{
    logs: Paginated<LogRow>;
    filters: Filters;
    users: Option<number>[];
    agencies: Option<number>[];
    groups: Option<string>[];
    exportLimit: number;
}>();

const ONLY = ['logs', 'filters'];
const table = useTable<Filters>(route('admin.audit.index'), props.filters, { only: ONLY });

const columns: Column[] = [
    { key: 'created_at', label: 'When', sortable: true },
    { key: 'user', label: 'User' },
    { key: 'agency', label: 'Agency' },
    { key: 'action', label: 'Action', sortable: true },
    { key: 'description', label: 'Description', sortable: true },
    { key: 'ip_address', label: 'IP address', sortable: true },
];

const userOptions = computed<Option<string>[]>(() => [...props.users.map((user) => ({ value: String(user.value), label: user.label })), { value: 'system', label: 'System (no user)' }]);
const agencyOptions = computed<Option<string>[]>(() => props.agencies.map((agency) => ({ value: String(agency.value), label: agency.label })));
const hasFilters = computed(() => Boolean(table.filters.search || table.filters.user || table.filters.agency || table.filters.group || table.filters.from || table.filters.to));

/** The export uses exactly the filters that are applied to the table. */
const exportUrl = computed(() => {
    const query: Record<string, string> = {};
    (['search', 'user', 'agency', 'group', 'from', 'to'] as const).forEach((key) => {
        const value = table.filters[key];
        if (value) query[key] = String(value);
    });
    return route('admin.audit.export', query);
});

const VERB_TONES: Array<[RegExp, BadgeTone]> = [
    [/(deleted|removed|deactivated|failed|disabled)$/, 'danger'],
    [/(created|added|verified|reactivated|enabled|login)$/, 'success'],
    [/(published|primary_changed)$/, 'brand'],
];
const tone = (action: string): BadgeTone => VERB_TONES.find(([pattern]) => pattern.test(action))?.[1] ?? 'neutral';

const active = ref<LogRow | null>(null);
const drawerOpen = computed({ get: () => active.value !== null, set: (value: boolean) => !value && (active.value = null) });

function display(value: unknown): string {
    if (value === null || value === undefined || value === '') return '—';
    if (typeof value === 'boolean') return value ? 'Yes' : 'No';
    if (typeof value === 'object') return JSON.stringify(value);
    return String(value);
}

const label = (field: string): string => field.replace(/[._]/g, ' ').replace(/^\w/, (char) => char.toUpperCase());
</script>

<template>
    <AdminLayout title="Audit Logs" :breadcrumbs="[{ label: 'Audit Logs' }]">
        <PageHeader title="Audit Logs" description="Who changed what, and when. Entries are written automatically and cannot be edited or deleted here.">
            <template #actions>
                <Button variant="secondary" :href="exportUrl" external :class="!logs.total && 'pointer-events-none opacity-50'" :aria-disabled="!logs.total || undefined" :tabindex="logs.total ? undefined : -1"
                        :title="logs.total > exportLimit ? `Exports the newest ${formatNumber(exportLimit)} matching entries` : undefined">
                    <Download class="size-4" /> Export CSV
                </Button>
            </template>
        </PageHeader>

        <div class="card overflow-hidden">
            <div class="flex flex-wrap items-center gap-2 border-b border-line px-5 py-3">
                <SearchInput v-model="table.filters.search" placeholder="Search description or action…" />
                <Select v-model="table.filters.user" :options="userOptions" placeholder="All users" class="w-[calc(50%-0.25rem)] sm:w-44" size="sm" aria-label="Filter by user" />
                <Select v-model="table.filters.agency" :options="agencyOptions" placeholder="All agencies" class="w-[calc(50%-0.25rem)] sm:w-48" size="sm" aria-label="Filter by agency" />
                <Select v-model="table.filters.group" :options="groups" placeholder="All actions" class="w-[calc(50%-0.25rem)] sm:w-36" size="sm" aria-label="Filter by action group" />
                <label class="flex items-center gap-1.5 text-xs text-muted">
                    <span>From</span>
                    <input v-model="table.filters.from" type="date" class="control w-[9.5rem] py-1.5 text-[13px]" :max="table.filters.to ?? undefined" aria-label="From date" />
                </label>
                <label class="flex items-center gap-1.5 text-xs text-muted">
                    <span>To</span>
                    <input v-model="table.filters.to" type="date" class="control w-[9.5rem] py-1.5 text-[13px]" :min="table.filters.from ?? undefined" aria-label="To date" />
                </label>
                <Button v-if="hasFilters" variant="ghost" size="sm" @click="table.reset()"><Undo2 class="size-3.5" /> Reset</Button>
                <Select v-model="table.filters.per_page" :options="[{ value: 25, label: '25 / page' }, { value: 50, label: '50 / page' }, { value: 100, label: '100 / page' }]" placeholder="25 / page" class="ml-auto w-32" size="sm" aria-label="Rows per page" />
            </div>

            <DataTable :rows="logs.data" :columns="columns" primary="description" :sort="table.filters.sort ?? 'created_at'" :direction="table.filters.sort ? table.filters.direction : 'desc'" @sort="table.sortBy">
                <template #cell-created_at="{ row }">
                    <span class="block whitespace-nowrap text-ink" :title="timeAgo(row.created_at)">{{ formatDate(row.created_at, { day: 'numeric', month: 'short', year: 'numeric' }) }}</span>
                    <span class="block whitespace-nowrap text-[11.5px] tabular-nums text-muted">{{ formatDate(row.created_at, { hour: '2-digit', minute: '2-digit', second: '2-digit' }) }}</span>
                </template>
                <template #cell-user="{ row }">
                    <span v-if="row.user" class="flex items-center gap-2">
                        <Avatar :name="row.user.name" size="sm" />
                        <span class="max-w-36 truncate" :title="row.user.email">{{ row.user.name }}</span>
                    </span>
                    <span v-else class="text-muted">System</span>
                </template>
                <template #cell-agency="{ row }">
                    <span v-if="row.agency" class="block max-w-40 truncate">{{ row.agency.name }}</span>
                    <span v-else class="text-muted">Platform</span>
                </template>
                <template #cell-action="{ row }"><Badge :tone="tone(row.action)" size="sm" class="font-mono">{{ row.action }}</Badge></template>
                <template #cell-description="{ row }">
                    <button type="button" class="block max-w-[26rem] text-left text-ink hover:underline md:truncate" @click="active = row">{{ row.description }}</button>
                    <span v-if="row.changes.length" class="text-[11.5px] text-muted">{{ row.changes.length }} {{ row.changes.length === 1 ? 'field' : 'fields' }} changed</span>
                </template>
                <template #cell-ip_address="{ row }"><span class="font-mono text-[12px]">{{ row.ip_address ?? '—' }}</span></template>

                <template #actions="{ row }">
                    <Button variant="ghost" size="sm" :aria-label="`View details of entry ${row.id}`" @click="active = row">{{ row.changes.length ? 'View changes' : 'Details' }}</Button>
                </template>

                <template #empty>
                    <EmptyState :icon="ShieldCheck" :title="hasFilters ? 'No entries match these filters' : 'No activity recorded yet'"
                                :description="hasFilters ? 'Try a wider date range or clear the filters.' : 'Changes made in the dashboard appear here automatically.'">
                        <Button v-if="hasFilters" variant="secondary" @click="table.reset()">Clear filters</Button>
                    </EmptyState>
                </template>
            </DataTable>

            <div class="border-t border-line"><Pagination :meta="logs" :only="ONLY" /></div>
        </div>

        <Drawer v-model:open="drawerOpen" title="Audit entry" :description="active ? formatDateTime(active.created_at) : undefined" width="lg">
            <div v-if="active" class="space-y-6">
                <div>
                    <Badge :tone="tone(active.action)" class="font-mono">{{ active.action }}</Badge>
                    <p class="mt-3 text-[15px] font-medium leading-snug text-ink">{{ active.description }}</p>
                </div>

                <dl class="grid grid-cols-1 gap-x-6 gap-y-4 text-[13px] sm:grid-cols-2">
                    <div>
                        <dt class="text-[11px] uppercase tracking-wide text-faint">User</dt>
                        <dd class="mt-0.5 text-ink">{{ active.user?.name ?? 'System' }}<span v-if="active.user" class="block break-all text-xs text-muted">{{ active.user.email }}</span></dd>
                    </div>
                    <div>
                        <dt class="text-[11px] uppercase tracking-wide text-faint">Agency</dt>
                        <dd class="mt-0.5 text-ink">{{ active.agency?.name ?? 'Platform-wide' }}</dd>
                    </div>
                    <div>
                        <dt class="text-[11px] uppercase tracking-wide text-faint">When</dt>
                        <dd class="mt-0.5 text-ink">{{ formatDate(active.created_at, { dateStyle: 'full', timeStyle: 'medium' }) }}</dd>
                    </div>
                    <div>
                        <dt class="text-[11px] uppercase tracking-wide text-faint">Record</dt>
                        <dd class="mt-0.5 text-ink">{{ active.subject ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-[11px] uppercase tracking-wide text-faint">IP address</dt>
                        <dd class="mt-0.5 font-mono text-[12px] text-ink">{{ active.ip_address ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-[11px] uppercase tracking-wide text-faint">Browser</dt>
                        <dd class="mt-0.5 break-words text-xs leading-relaxed text-body">{{ active.user_agent ?? '—' }}</dd>
                    </div>
                </dl>

                <section class="border-t border-line pt-5">
                    <h3 class="text-[13px] font-semibold text-ink">Changes</h3>
                    <ul v-if="active.changes.length" class="mt-3 divide-y divide-line rounded-md border border-line">
                        <li v-for="change in active.changes" :key="change.field" class="px-3.5 py-3">
                            <p class="text-xs font-medium text-muted">{{ label(change.field) }}</p>
                            <div class="mt-1.5 grid items-start gap-2 text-[13px] sm:grid-cols-[minmax(0,1fr)_auto_minmax(0,1fr)]">
                                <p class="break-words rounded bg-danger-soft/70 px-2 py-1 text-body" :class="display(change.from) !== '—' && 'line-through decoration-danger/40'"><span class="sr-only">Before: </span>{{ display(change.from) }}</p>
                                <ArrowRight class="mt-1.5 hidden size-3.5 text-faint sm:block" aria-hidden="true" />
                                <p class="break-words rounded bg-success-soft px-2 py-1 font-medium text-ink"><span class="sr-only">After: </span>{{ display(change.to) }}</p>
                            </div>
                        </li>
                    </ul>
                    <p v-else class="mt-2 text-[13px] text-muted">No field-level changes were stored for this entry.</p>
                </section>
            </div>
        </Drawer>
    </AdminLayout>
</template>
