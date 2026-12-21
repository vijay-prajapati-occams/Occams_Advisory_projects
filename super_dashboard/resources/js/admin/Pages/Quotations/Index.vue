<script setup lang="ts">
/**
 * Quotations: every quotation issued for the agencies the user may work with.
 * Server-driven table with search, status tabs, agency / date filters, sorting and pagination.
 */
import { Link, router } from '@inertiajs/vue3';
import { CircleCheck, Copy, Download, Ellipsis, Eye, FilePlus2, FileText, Pencil, Send, Trash2, TriangleAlert, Undo2 } from '@lucide/vue';
import { computed } from 'vue';
import DateRange from '@/Components/sales/DateRange.vue';
import { quoteMoney } from '@/Components/sales/quotationMath';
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
import { useTable } from '@/composables/useTable';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { route } from '@/lib/route';
import { formatDate } from '@/lib/utils';
import type { Option, Paginated, TableFilters } from '@/types';

interface QuotationRow {
    id: number;
    reference: string;
    version: number;
    customer_name: string;
    customer_email: string | null;
    agency: { id: number; name: string } | null;
    package_title: string | null;
    destination: string | null;
    total: number;
    currency: string;
    status: string;
    valid_until: string | null;
    is_overdue: boolean;
    created_at: string;
}

interface Filters extends TableFilters {
    agency: string | null;
    status: string | null;
    from: string | null;
    to: string | null;
}

const props = defineProps<{
    quotations: Paginated<QuotationRow>;
    filters: Filters;
    statuses: Option<string>[];
    counts: Record<string, number>;
    agencies: Option<number>[];
}>();

const ONLY = ['quotations', 'filters', 'counts'];

const confirm = useConfirm();
const table = useTable<Filters>(route('admin.quotations.index'), props.filters, { only: ONLY });

const agencyOptions = computed(() => props.agencies.map((agency) => ({ value: String(agency.value), label: agency.label })));

const columns: Column[] = [
    { key: 'number', label: 'Number', sortable: true },
    { key: 'customer_name', label: 'Customer', sortable: true },
    { key: 'agency', label: 'Agency' },
    { key: 'package_title', label: 'Package' },
    { key: 'total', label: 'Total', sortable: true, align: 'right' },
    { key: 'status', label: 'Status', sortable: true },
    { key: 'valid_until', label: 'Valid until', sortable: true },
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
const hasFilters = computed(() => Boolean(table.filters.search || table.filters.agency || table.filters.status || table.filters.from || table.filters.to));

function markSent(row: QuotationRow): void {
    router.post(route('admin.quotations.sent', row.id), {}, { preserveScroll: true });
}

function setStatus(row: QuotationRow, status: 'accepted' | 'expired'): void {
    router.patch(route('admin.quotations.status', row.id), { status }, { preserveScroll: true });
}

async function revise(row: QuotationRow): Promise<void> {
    const ok = await confirm({
        title: `Revise ${row.reference}?`,
        message: 'A new draft version is created with the same content. This version is kept as it was sent and marked as revised.',
        confirmLabel: 'Create revision',
    });
    if (ok) router.post(route('admin.quotations.revise', row.id));
}

async function destroy(row: QuotationRow): Promise<void> {
    const ok = await confirm({ title: `Delete draft ${row.reference}?`, message: 'The draft is removed. Its number is not reused.', confirmLabel: 'Delete draft', tone: 'danger' });
    if (ok) router.delete(route('admin.quotations.destroy', row.id), { preserveScroll: true });
}
</script>

<template>
    <AdminLayout title="Quotations" :breadcrumbs="[{ label: 'Quotations' }]">
        <PageHeader title="Quotations" description="Branded price quotations for your customers. Build one from an agency's package, send it as a PDF and track it until it is accepted.">
            <template #actions>
                <Button variant="accent" :href="route('admin.quotations.create')"><FilePlus2 class="size-4" /> New quotation</Button>
            </template>
        </PageHeader>

        <div class="card overflow-hidden">
            <Tabs v-model="activeStatus" :tabs="statusTabs" class="px-5 pt-3" />

            <div class="flex flex-wrap items-center gap-2 border-b border-line px-5 py-3">
                <SearchInput v-model="table.filters.search" placeholder="Search number, customer or package…" class="sm:w-64" />
                <Select v-if="agencies.length > 1" v-model="table.filters.agency" :options="agencyOptions" placeholder="All agencies" class="w-44" size="sm" aria-label="Filter by agency" />
                <DateRange v-model:from="table.filters.from" v-model:to="table.filters.to" label="Created" />
                <Button v-if="hasFilters" variant="ghost" size="sm" @click="table.reset()"><Undo2 class="size-3.5" /> Reset</Button>
                <Select v-model="table.filters.per_page" :options="[{ value: 15, label: '15 / page' }, { value: 25, label: '25 / page' }, { value: 50, label: '50 / page' }]" placeholder="15 / page" class="ml-auto w-[7.25rem]" size="sm" aria-label="Rows per page" />
            </div>

            <DataTable :rows="quotations.data" :columns="columns" :sort="table.filters.sort" :direction="table.filters.direction" @sort="table.sortBy">
                <template #cell-number="{ row }">
                    <Link :href="route('admin.quotations.show', row.id)" class="group/link inline-flex items-center gap-2.5">
                        <span class="inline-grid size-8 shrink-0 place-items-center rounded-lg bg-canvas text-muted ring-1 ring-line"><FileText class="size-4" aria-hidden="true" /></span>
                        <span>
                            <span class="block whitespace-nowrap font-mono text-[12.5px] font-semibold text-ink group-hover/link:underline">{{ row.reference }}</span>
                            <span class="block text-[11.5px] font-normal text-muted">{{ formatDate(row.created_at) }}</span>
                        </span>
                    </Link>
                </template>
                <template #cell-customer_name="{ row }">
                    <span class="block max-w-48 truncate font-medium text-ink">{{ row.customer_name }}</span>
                    <span class="block max-w-48 truncate text-[12px] text-muted">{{ row.customer_email ?? 'No e-mail address' }}</span>
                </template>
                <template #cell-agency="{ row }"><span class="whitespace-nowrap">{{ row.agency?.name ?? '—' }}</span></template>
                <template #cell-package_title="{ row }"><span class="line-clamp-1 max-w-52">{{ row.package_title ?? row.destination ?? 'Custom trip' }}</span></template>
                <template #cell-total="{ row }"><span class="whitespace-nowrap font-semibold text-ink">{{ quoteMoney(row.total, row.currency) }}</span></template>
                <template #cell-status="{ row }"><StatusBadge :status="row.status" /></template>
                <template #cell-valid_until="{ row }">
                    <span class="inline-flex items-center gap-1.5 whitespace-nowrap" :class="row.is_overdue && 'font-medium text-danger'">
                        <TriangleAlert v-if="row.is_overdue" class="size-3.5" aria-hidden="true" />
                        {{ formatDate(row.valid_until) }}
                        <span v-if="row.is_overdue" class="sr-only">(validity has passed)</span>
                    </span>
                </template>

                <template #actions="{ row }">
                    <Dropdown>
                        <template #trigger>
                            <Button variant="ghost" size="sm" icon :aria-label="`Actions for ${row.reference}`"><Ellipsis class="size-4" /></Button>
                        </template>
                        <DropdownItem :icon="Eye" :href="route('admin.quotations.show', row.id)">Open quotation</DropdownItem>
                        <DropdownItem v-if="row.status === 'draft'" :icon="Pencil" :href="route('admin.quotations.edit', row.id)">Edit draft</DropdownItem>
                        <DropdownItem :icon="Download" :href="route('admin.quotations.pdf', row.id)" external>Download PDF</DropdownItem>
                        <DropdownItem separator />
                        <DropdownItem v-if="row.status === 'draft'" :icon="Send" @select="markSent(row)">Mark as sent</DropdownItem>
                        <DropdownItem v-if="row.status === 'sent' || row.status === 'expired'" :icon="CircleCheck" @select="setStatus(row, 'accepted')">Mark as accepted</DropdownItem>
                        <DropdownItem v-if="!['draft', 'revised'].includes(row.status)" :icon="Copy" @select="revise(row)">Revise</DropdownItem>
                        <DropdownItem v-if="row.status === 'draft'" :icon="Trash2" tone="danger" @select="destroy(row)">Delete draft</DropdownItem>
                    </Dropdown>
                </template>

                <template #empty>
                    <EmptyState :icon="FileText" :title="hasFilters ? 'No quotations match these filters' : 'No quotations yet'"
                                :description="hasFilters ? 'Try a different search or clear the filters.' : 'Create a quotation from one of an agency\'s packages – or start from a lead to prefill the customer.'">
                        <Button v-if="hasFilters" variant="secondary" @click="table.reset()">Clear filters</Button>
                        <Button v-else variant="accent" :href="route('admin.quotations.create')"><FilePlus2 class="size-4" /> New quotation</Button>
                    </EmptyState>
                </template>
            </DataTable>

            <div class="border-t border-line"><Pagination :meta="quotations" :only="ONLY" /></div>
        </div>
    </AdminLayout>
</template>
