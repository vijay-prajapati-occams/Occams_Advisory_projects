<script setup lang="ts">
/**
 * Inquiries: every message and quotation request submitted through the agency websites.
 * Server-driven table (search / filters / sorting / pagination / bulk actions) with a detail drawer;
 * opening an inquiry marks it as read.
 */
import { router } from '@inertiajs/vue3';
import {
    ArrowUpRight, CalendarDays, Ellipsis, ExternalLink, Eye, Inbox, LoaderCircle, Mail, MailOpen, MapPin, MessageCircle, Package, Phone, Trash2, Undo2, Users, Wallet,
} from '@lucide/vue';
import { computed, onMounted, ref } from 'vue';
import DateRange from '@/Components/sales/DateRange.vue';
import Button from '@/Components/ui/Button.vue';
import DataTable, { type Column } from '@/Components/ui/DataTable.vue';
import Drawer from '@/Components/ui/Drawer.vue';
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
import { useToast } from '@/composables/useToast';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { http, HttpError } from '@/lib/http';
import { hasRoute, route } from '@/lib/route';
import { formatDate, formatDateTime, timeAgo } from '@/lib/utils';
import type { Option, Paginated, TableFilters } from '@/types';

interface InquiryRow {
    id: number;
    name: string;
    email: string | null;
    phone: string | null;
    type: string;
    agency: { id: number; name: string } | null;
    package_title: string | null;
    destination: string | null;
    excerpt: string | null;
    travel_date: string | null;
    lead_id: number | null;
    is_read: boolean;
    created_at: string;
}

interface InquiryDetail {
    id: number;
    type: string;
    type_label: string;
    name: string;
    email: string | null;
    phone: string | null;
    whatsapp: string | null;
    whatsapp_link: string | null;
    destination: string | null;
    travel_date: string | null;
    adults: number | null;
    children: number | null;
    budget: string | null;
    message: string | null;
    package: { id: number | null; title: string | null; current_title: string | null } | null;
    source_url: string | null;
    user_agent: string | null;
    agency: { id: number; name: string } | null;
    lead: { id: number; name: string; status: string; assignee: string | null } | null;
    is_read: boolean;
    read_at: string | null;
    created_at: string;
}

interface Filters extends TableFilters {
    agency: string | null;
    type: string | null;
    unread: string | null;
    from: string | null;
    to: string | null;
}

const props = defineProps<{
    inquiries: Paginated<InquiryRow>;
    filters: Filters;
    types: Option<string>[];
    agencies: Option<number>[];
    counts: { all: number; unread: number };
    open: number | null;
}>();

const ONLY = ['inquiries', 'filters', 'counts', 'nav'];

const { can } = usePermissions();
const confirm = useConfirm();
const toast = useToast();
const table = useTable<Filters>(route('admin.inquiries.index'), props.filters, { only: ONLY });

const canManage = computed(() => can('leads.manage'));
const agencyOptions = computed(() => props.agencies.map((agency) => ({ value: String(agency.value), label: agency.label })));

const columns: Column[] = [
    { key: 'name', label: 'From', sortable: true },
    { key: 'type', label: 'Type', sortable: true },
    { key: 'agency', label: 'Agency' },
    { key: 'package_title', label: 'Interested in' },
    { key: 'excerpt', label: 'Message', hideOnMobile: true },
    { key: 'created_at', label: 'Received', sortable: true },
];

const tabs = computed(() => [
    { value: '', label: 'All inquiries', count: props.counts.all },
    { value: '1', label: 'Unread', count: props.counts.unread },
]);
const activeTab = computed({
    get: () => (table.filters.unread === '1' ? '1' : ''),
    set: (value: string) => (table.filters.unread = value || null),
});
const hasFilters = computed(() => Boolean(table.filters.search || table.filters.agency || table.filters.type || table.filters.unread || table.filters.from || table.filters.to));

// --- Detail drawer -------------------------------------------------------------------------------
const drawerOpen = ref(false);
const loading = ref(false);
const detail = ref<InquiryDetail | null>(null);
const loadError = ref<string | null>(null);

async function openInquiry(id: number): Promise<void> {
    drawerOpen.value = true;
    loading.value = true;
    loadError.value = null;
    detail.value = null;

    const row = props.inquiries.data.find((inquiry) => inquiry.id === id);

    try {
        const response = await http.get<{ inquiry: InquiryDetail }>(route('admin.inquiries.show', id));
        detail.value = response.inquiry;

        // Opening marked it as read on the server: refresh the row, the counters and the top-bar badge.
        if (!row || !row.is_read) router.reload({ only: ONLY });
    } catch (error) {
        loadError.value = error instanceof HttpError && error.status === 404 ? 'This inquiry no longer exists.' : 'The inquiry could not be loaded. Please try again.';
    } finally {
        loading.value = false;
    }
}

onMounted(() => {
    if (props.open) openInquiry(props.open);
});

const travellers = computed(() => {
    const inquiry = detail.value;
    if (!inquiry || (inquiry.adults === null && inquiry.children === null)) return null;
    const parts = [];
    if (inquiry.adults) parts.push(`${inquiry.adults} ${inquiry.adults === 1 ? 'adult' : 'adults'}`);
    if (inquiry.children) parts.push(`${inquiry.children} ${inquiry.children === 1 ? 'child' : 'children'}`);
    return parts.join(', ') || null;
});

// --- Actions -------------------------------------------------------------------------------------
function setRead(id: number, read: boolean): void {
    router.patch(route('admin.inquiries.read', id), { read }, {
        preserveScroll: true,
        onSuccess: () => {
            if (detail.value?.id === id) drawerOpen.value = false;
        },
    });
}

async function destroy(id: number, name: string): Promise<void> {
    const ok = await confirm({
        title: `Delete the inquiry from ${name}?`,
        message: 'The message is removed from this list. The lead and its history are kept.',
        confirmLabel: 'Delete inquiry',
        tone: 'danger',
    });
    if (!ok) return;

    drawerOpen.value = false;
    router.delete(route('admin.inquiries.destroy', id), { preserveScroll: true });
}

async function bulk(action: 'read' | 'unread' | 'delete', ids: number[]): Promise<void> {
    if (action === 'delete') {
        const ok = await confirm({
            title: `Delete ${ids.length} ${ids.length === 1 ? 'inquiry' : 'inquiries'}?`,
            message: 'The messages are removed from this list. Leads and their history are kept.',
            confirmLabel: 'Delete',
            tone: 'danger',
        });
        if (!ok) return;
    }

    router.post(route('admin.inquiries.bulk'), { action, ids }, {
        preserveScroll: true,
        onSuccess: () => (table.selected.value = []),
        onError: () => toast.error('The selected inquiries could not be updated.'),
    });
}
</script>

<template>
    <AdminLayout title="Inquiries" :breadcrumbs="[{ label: 'Inquiries' }]">
        <PageHeader title="Inquiries" description="Every message and quotation request submitted through your agency websites. Each one is attached to a lead.">
            <template #actions>
                <Button v-if="hasRoute('admin.leads.index')" variant="secondary" :href="route('admin.leads.index')"><Users class="size-4" /> Lead pipeline</Button>
            </template>
        </PageHeader>

        <div class="card overflow-hidden">
            <Tabs v-model="activeTab" :tabs="tabs" class="px-5 pt-3" />

            <div class="flex flex-wrap items-center gap-2 border-b border-line px-5 py-3">
                <SearchInput v-model="table.filters.search" placeholder="Search name, e-mail, phone or message…" class="sm:w-64" />
                <Select v-if="agencies.length > 1" v-model="table.filters.agency" :options="agencyOptions" placeholder="All agencies" class="w-44" size="sm" aria-label="Filter by agency" />
                <Select v-model="table.filters.type" :options="types" placeholder="All types" class="w-40" size="sm" aria-label="Filter by type" />
                <DateRange v-model:from="table.filters.from" v-model:to="table.filters.to" label="Received" />
                <Button v-if="hasFilters" variant="ghost" size="sm" @click="table.reset()"><Undo2 class="size-3.5" /> Reset</Button>
                <Select v-model="table.filters.per_page" :options="[{ value: 15, label: '15 / page' }, { value: 25, label: '25 / page' }, { value: 50, label: '50 / page' }]" placeholder="15 / page" class="ml-auto w-[7.25rem]" size="sm" aria-label="Rows per page" />
            </div>

            <DataTable :rows="inquiries.data" :columns="columns" :sort="table.filters.sort" :direction="table.filters.direction"
                       :selectable="canManage" v-model:selected="table.selected.value" @sort="table.sortBy">
                <template #bulk="{ ids }">
                    <Button size="xs" variant="secondary" @click="bulk('read', ids)"><MailOpen class="size-3.5" /> Mark read</Button>
                    <Button size="xs" variant="secondary" @click="bulk('unread', ids)"><Mail class="size-3.5" /> Mark unread</Button>
                    <Button size="xs" variant="danger" @click="bulk('delete', ids)"><Trash2 class="size-3.5" /> Delete</Button>
                </template>

                <template #cell-name="{ row }">
                    <button type="button" class="group/open flex max-w-full items-start gap-2.5 rounded-sm text-left" :aria-label="`Open inquiry from ${row.name}${row.is_read ? '' : ' (unread)'}`" @click="openInquiry(row.id)">
                        <span class="mt-[7px] size-2 shrink-0 rounded-full" :class="row.is_read ? 'bg-transparent' : 'bg-brand-500 ring-4 ring-brand-500/15'" aria-hidden="true" />
                        <span class="min-w-0">
                            <span class="block truncate group-hover/open:underline" :class="row.is_read ? 'font-medium text-body' : 'font-semibold text-ink'">{{ row.name }}</span>
                            <span class="block truncate text-[12px] font-normal text-muted">{{ row.email ?? row.phone ?? 'No contact details' }}</span>
                        </span>
                    </button>
                </template>
                <template #cell-type="{ row }"><StatusBadge :status="row.type" size="sm" /></template>
                <template #cell-agency="{ row }"><span class="whitespace-nowrap">{{ row.agency?.name ?? '—' }}</span></template>
                <template #cell-package_title="{ row }">
                    <span class="line-clamp-1 max-w-52" :class="!row.is_read && 'text-ink'">{{ row.package_title ?? row.destination ?? '—' }}</span>
                </template>
                <template #cell-excerpt="{ row }">
                    <span class="line-clamp-1 max-w-72 text-muted" :class="!row.is_read && 'text-body'">{{ row.excerpt ?? '—' }}</span>
                </template>
                <template #cell-created_at="{ row }">
                    <time :datetime="row.created_at" :title="formatDateTime(row.created_at)" class="whitespace-nowrap" :class="!row.is_read && 'font-medium text-ink'">{{ timeAgo(row.created_at) }}</time>
                </template>

                <template #actions="{ row }">
                    <Dropdown>
                        <template #trigger>
                            <Button variant="ghost" size="sm" icon :aria-label="`Actions for the inquiry from ${row.name}`"><Ellipsis class="size-4" /></Button>
                        </template>
                        <DropdownItem :icon="Eye" @select="openInquiry(row.id)">Open inquiry</DropdownItem>
                        <DropdownItem v-if="row.lead_id" :icon="ArrowUpRight" :href="route('admin.leads.show', row.lead_id)">Open lead</DropdownItem>
                        <template v-if="canManage">
                            <DropdownItem separator />
                            <DropdownItem v-if="row.is_read" :icon="Mail" @select="setRead(row.id, false)">Mark as unread</DropdownItem>
                            <DropdownItem v-else :icon="MailOpen" @select="setRead(row.id, true)">Mark as read</DropdownItem>
                            <DropdownItem :icon="Trash2" tone="danger" @select="destroy(row.id, row.name)">Delete</DropdownItem>
                        </template>
                    </Dropdown>
                </template>

                <template #empty>
                    <EmptyState :icon="Inbox" :title="hasFilters ? 'No inquiries match these filters' : 'No inquiries yet'"
                                :description="hasFilters ? 'Try a different search or clear the filters.' : 'Messages sent through the contact and quotation forms of your agency websites appear here.'">
                        <Button v-if="hasFilters" variant="secondary" @click="table.reset()">Clear filters</Button>
                    </EmptyState>
                </template>
            </DataTable>

            <div class="border-t border-line"><Pagination :meta="inquiries" :only="ONLY" /></div>
        </div>

        <!-- Detail drawer -->
        <Drawer v-model:open="drawerOpen" :title="detail?.name ?? 'Inquiry'" :description="detail ? `${detail.type_label} · ${detail.agency?.name ?? 'Unknown agency'}` : undefined" width="lg">
            <div v-if="loading" class="grid place-items-center py-24 text-muted" role="status">
                <span class="inline-flex items-center gap-2 text-[13px]"><LoaderCircle class="size-4 animate-spin" aria-hidden="true" /> Loading inquiry…</span>
            </div>
            <p v-else-if="loadError" class="rounded-md border border-danger/20 bg-danger-soft px-4 py-3 text-[13px] font-medium text-danger" role="alert">{{ loadError }}</p>

            <div v-else-if="detail" class="space-y-6">
                <div class="flex flex-wrap items-center gap-2">
                    <StatusBadge :status="detail.type" />
                    <span class="text-[13px] text-muted">Received {{ formatDateTime(detail.created_at) }}</span>
                </div>

                <section aria-labelledby="inquiry-contact">
                    <h3 id="inquiry-contact" class="eyebrow mb-2">Contact</h3>
                    <div class="flex flex-wrap gap-2">
                        <Button v-if="detail.email" variant="secondary" size="sm" :href="`mailto:${detail.email}`" external><Mail class="size-3.5" /> {{ detail.email }}</Button>
                        <Button v-if="detail.phone" variant="secondary" size="sm" :href="`tel:${detail.phone.replace(/[^0-9+]/g, '')}`" external><Phone class="size-3.5" /> {{ detail.phone }}</Button>
                        <Button v-if="detail.whatsapp_link" variant="secondary" size="sm" :href="detail.whatsapp_link" external target="_blank" rel="noopener noreferrer"><MessageCircle class="size-3.5" /> WhatsApp {{ detail.whatsapp }}</Button>
                        <p v-if="!detail.email && !detail.phone && !detail.whatsapp" class="text-[13px] text-muted">No contact details were provided.</p>
                    </div>
                </section>

                <section aria-labelledby="inquiry-message">
                    <h3 id="inquiry-message" class="eyebrow mb-2">Message</h3>
                    <p v-if="detail.message" class="whitespace-pre-line break-words rounded-lg border border-line bg-canvas/60 px-4 py-3 text-[13.5px] leading-relaxed text-ink">{{ detail.message }}</p>
                    <p v-else class="text-[13px] text-muted">No message was written.</p>
                </section>

                <section aria-labelledby="inquiry-trip">
                    <h3 id="inquiry-trip" class="eyebrow mb-2">Trip details</h3>
                    <dl class="grid grid-cols-1 gap-x-6 gap-y-3 text-[13px] sm:grid-cols-2">
                        <div class="flex items-start gap-2.5 sm:col-span-2">
                            <Package class="mt-0.5 size-4 shrink-0 text-faint" aria-hidden="true" />
                            <div class="min-w-0"><dt class="text-xs text-muted">Package</dt><dd class="font-medium text-ink">{{ detail.package?.title ?? 'No specific package' }}</dd></div>
                        </div>
                        <div class="flex items-start gap-2.5">
                            <MapPin class="mt-0.5 size-4 shrink-0 text-faint" aria-hidden="true" />
                            <div><dt class="text-xs text-muted">Destination</dt><dd class="font-medium text-ink">{{ detail.destination ?? '—' }}</dd></div>
                        </div>
                        <div class="flex items-start gap-2.5">
                            <CalendarDays class="mt-0.5 size-4 shrink-0 text-faint" aria-hidden="true" />
                            <div><dt class="text-xs text-muted">Travel date</dt><dd class="font-medium text-ink">{{ formatDate(detail.travel_date) }}</dd></div>
                        </div>
                        <div class="flex items-start gap-2.5">
                            <Users class="mt-0.5 size-4 shrink-0 text-faint" aria-hidden="true" />
                            <div><dt class="text-xs text-muted">Travellers</dt><dd class="font-medium text-ink">{{ travellers ?? '—' }}</dd></div>
                        </div>
                        <div class="flex items-start gap-2.5">
                            <Wallet class="mt-0.5 size-4 shrink-0 text-faint" aria-hidden="true" />
                            <div><dt class="text-xs text-muted">Budget</dt><dd class="font-medium text-ink">{{ detail.budget ?? '—' }}</dd></div>
                        </div>
                    </dl>
                </section>

                <section aria-labelledby="inquiry-source">
                    <h3 id="inquiry-source" class="eyebrow mb-2">Source</h3>
                    <a v-if="detail.source_url" :href="detail.source_url" target="_blank" rel="noopener noreferrer nofollow" class="inline-flex max-w-full items-center gap-1.5 text-[13px] text-info underline-offset-2 hover:underline">
                        <ExternalLink class="size-3.5 shrink-0" aria-hidden="true" /><span class="truncate">{{ detail.source_url }}</span>
                    </a>
                    <p v-else class="text-[13px] text-muted">The page the form was sent from was not recorded.</p>
                </section>

                <section v-if="detail.lead" aria-labelledby="inquiry-lead" class="rounded-lg border border-line p-4">
                    <h3 id="inquiry-lead" class="eyebrow mb-2">Lead</h3>
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-ink">{{ detail.lead.name }}</p>
                            <p class="mt-1 flex flex-wrap items-center gap-2 text-xs text-muted">
                                <StatusBadge :status="detail.lead.status" size="sm" />
                                <span>{{ detail.lead.assignee ? `Assigned to ${detail.lead.assignee}` : 'Unassigned' }}</span>
                            </p>
                        </div>
                        <Button variant="primary" size="sm" :href="route('admin.leads.show', detail.lead.id)">Open lead <ArrowUpRight class="size-3.5" /></Button>
                    </div>
                </section>
            </div>

            <template v-if="detail && canManage" #footer>
                <Button variant="ghost" size="sm" class="mr-auto text-danger hover:bg-danger-soft hover:text-danger" @click="destroy(detail.id, detail.name)"><Trash2 class="size-3.5" /> Delete</Button>
                <Button variant="secondary" size="sm" @click="setRead(detail.id, false)"><Mail class="size-3.5" /> Mark as unread</Button>
            </template>
        </Drawer>
    </AdminLayout>
</template>
