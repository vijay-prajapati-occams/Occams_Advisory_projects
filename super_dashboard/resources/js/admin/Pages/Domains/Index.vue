<script setup lang="ts">
/**
 * Domain Manager: every hostname on the platform in one table. Changes are made through the
 * agency-scoped routes, so the same server rules apply here and on the agency's Domains tab.
 */
import { Link, useForm } from '@inertiajs/vue3';
import { ArrowUpRight, BadgeCheck, CircleSlash, Ellipsis, FileKey2, Info, Link2, Plus, Power, RefreshCw, ShieldCheck, Star, Trash2, Undo2 } from '@lucide/vue';
import { computed, ref } from 'vue';
import DnsInstructions from '@/Components/platform/DnsInstructions.vue';
import { useDomainActions } from '@/Components/platform/domainActions';
import SslBadge from '@/Components/platform/SslBadge.vue';
import type { DomainPlatform, DomainRow } from '@/Components/platform/types';
import Badge from '@/Components/ui/Badge.vue';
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
import Tabs from '@/Components/ui/Tabs.vue';
import { useTable } from '@/composables/useTable';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { route } from '@/lib/route';
import { formatDate, timeAgo } from '@/lib/utils';
import type { Option, Paginated, TableFilters } from '@/types';

interface Filters extends TableFilters {
    type: string | null;
    status: string | null;
    primary: string | null;
    agency: string | null;
}

const props = defineProps<{
    domains: Paginated<DomainRow>;
    filters: Filters;
    types: Option<string>[];
    statuses: Option<string>[];
    counts: Record<string, number>;
    agencies: Option<number>[];
    platform: DomainPlatform;
}>();

const ONLY = ['domains', 'filters', 'counts'];

const table = useTable<Filters>(route('admin.domains.index'), props.filters, { only: ONLY });
const actions = useDomainActions({ only: ONLY });

const columns: Column[] = [
    { key: 'host', label: 'Domain', sortable: true },
    { key: 'agency', label: 'Website', sortable: true },
    { key: 'type', label: 'Type', sortable: true },
    { key: 'status', label: 'Status', sortable: true },
    { key: 'ssl_status', label: 'HTTPS', sortable: true },
    { key: 'verified_at', label: 'Verified', sortable: true },
    { key: 'last_checked_at', label: 'Last checked', sortable: true },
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
const agencyFilter = computed({
    get: () => (table.filters.agency ? Number(table.filters.agency) : null),
    set: (value: number | string | null) => (table.filters.agency = value === null ? null : String(value)),
});
const hasFilters = computed(() => Boolean(table.filters.search || table.filters.status || table.filters.type || table.filters.primary || table.filters.agency));

// --- Add custom domain ----------------------------------------------------------------------
const addOpen = ref(false);
const addForm = useForm<{ agency_id: number | null; host: string }>({ agency_id: null, host: '' });

function openAdd(): void {
    addForm.reset();
    addForm.clearErrors();
    addForm.agency_id = agencyFilter.value ?? (props.agencies.length === 1 ? props.agencies[0].value : null);
    addOpen.value = true;
}

function submitAdd(): void {
    if (!addForm.agency_id) {
        addForm.setError('agency_id', 'Choose the website this domain belongs to.');
        return;
    }

    const typed = addForm.host.trim().toLowerCase().replace(/^[a-z][a-z0-9+.-]*:\/\//, '').replace(/[/?#].*$/, '');

    addForm.post(route('admin.agencies.domains.store', addForm.agency_id), {
        preserveScroll: true,
        onSuccess: () => {
            addOpen.value = false;
            // Show the DNS records straight away when the new (pending) row is on this page of the table.
            dnsDomain.value = props.domains.data.find((domain) => domain.host === typed && domain.status === 'pending') ?? null;
        },
    });
}

// --- DNS instructions -----------------------------------------------------------------------
const dnsDomain = ref<DomainRow | null>(null);
const dnsOpen = computed({ get: () => dnsDomain.value !== null, set: (value: boolean) => !value && (dnsDomain.value = null) });
</script>

<template>
    <AdminLayout title="Domain Manager" :breadcrumbs="[{ label: 'Domain Manager' }]">
        <PageHeader title="Domain Manager" description="Every hostname that serves an agency website: managed subdomains and customer-owned custom domains.">
            <template #actions>
                <Button variant="primary" :disabled="!agencies.length" @click="openAdd"><Plus class="size-4" /> Add custom domain</Button>
            </template>
        </PageHeader>

        <div class="mb-6 grid gap-3 lg:grid-cols-3">
            <div class="flex gap-3 rounded-lg border border-line bg-surface px-4 py-3.5 shadow-card">
                <Link2 class="mt-0.5 size-4 shrink-0 text-muted" aria-hidden="true" />
                <div class="text-[13px] leading-relaxed">
                    <p class="font-semibold text-ink">Managed subdomains</p>
                    <p class="mt-0.5 text-muted">Every website gets <span class="font-mono text-[12px] text-body">name.{{ platform.base_domain }}</span>. It is active at once and served under the platform’s wildcard certificate.</p>
                </div>
            </div>
            <div class="flex gap-3 rounded-lg border border-line bg-surface px-4 py-3.5 shadow-card">
                <BadgeCheck class="mt-0.5 size-4 shrink-0 text-muted" aria-hidden="true" />
                <div class="text-[13px] leading-relaxed">
                    <p class="font-semibold text-ink">Custom domains need proof of ownership</p>
                    <p class="mt-0.5 text-muted">A custom domain stays offline until its DNS TXT record has been verified. Until then it cannot serve a website or become primary.</p>
                </div>
            </div>
            <div class="flex gap-3 rounded-lg border border-line bg-surface px-4 py-3.5 shadow-card">
                <ShieldCheck class="mt-0.5 size-4 shrink-0 text-muted" aria-hidden="true" />
                <div class="text-[13px] leading-relaxed">
                    <p class="font-semibold text-ink">HTTPS for custom domains</p>
                    <p class="mt-0.5 text-muted">This application does not issue certificates. After verification, issue one on your web server or proxy, then use “Check HTTPS” to confirm it.</p>
                </div>
            </div>
        </div>

        <p v-if="platform.verifier === 'fake'" class="mb-6 flex items-start gap-2 rounded-lg border border-warning/30 bg-warning-soft px-4 py-3 text-[13px] text-body">
            <Info class="mt-0.5 size-4 shrink-0 text-warning" aria-hidden="true" />
            <span><span class="font-semibold text-ink">Development verifier is active.</span> Domains are approved without a DNS lookup (hosts starting with “fail.” are rejected). Set <span class="font-mono text-[12px]">TENANCY_DOMAIN_VERIFIER=dns</span> in production.</span>
        </p>

        <div class="card overflow-hidden">
            <Tabs v-model="activeStatus" :tabs="statusTabs" class="px-5 pt-3" />

            <div class="flex flex-wrap items-center gap-2 border-b border-line px-5 py-3">
                <SearchInput v-model="table.filters.search" placeholder="Search domain or website…" />
                <Select v-model="agencyFilter" :options="agencies" placeholder="All websites" class="w-full sm:w-52" size="sm" aria-label="Filter by website" />
                <Select v-model="table.filters.type" :options="types" placeholder="All types" class="w-[calc(50%-0.25rem)] sm:w-44" size="sm" aria-label="Filter by type" />
                <Select v-model="table.filters.primary" :options="[{ value: 'yes', label: 'Primary only' }, { value: 'no', label: 'Not primary' }]" placeholder="Primary or not" class="w-[calc(50%-0.25rem)] sm:w-40" size="sm" aria-label="Filter by primary flag" />
                <Button v-if="hasFilters" variant="ghost" size="sm" @click="table.reset()"><Undo2 class="size-3.5" /> Reset</Button>
            </div>

            <DataTable :rows="domains.data" :columns="columns" :sort="table.filters.sort" :direction="table.filters.direction" @sort="table.sortBy">
                <template #cell-host="{ row }">
                    <div class="flex min-w-0 items-center gap-2">
                        <span class="truncate font-mono text-[12.5px] font-medium text-ink">{{ row.host }}</span>
                        <Badge v-if="row.is_primary" tone="brand" size="sm"><Star class="size-2.5" aria-hidden="true" /> Primary</Badge>
                    </div>
                </template>
                <template #cell-agency="{ row }">
                    <Link :href="route('admin.agencies.domains.index', row.agency.id)" class="font-medium text-ink hover:underline">{{ row.agency.name }}</Link>
                </template>
                <template #cell-type="{ row }">{{ row.type === 'subdomain' ? 'Managed subdomain' : 'Custom domain' }}</template>
                <template #cell-status="{ row }">
                    <div class="max-w-56">
                        <StatusBadge :status="row.status" :label="row.status_label" />
                        <p v-if="row.last_error && row.status !== 'active'" class="mt-1 line-clamp-2 whitespace-normal text-[11.5px] leading-snug text-danger" :title="row.last_error">{{ row.last_error }}</p>
                    </div>
                </template>
                <template #cell-ssl_status="{ row }"><SslBadge :status="row.ssl_status" size="sm" /></template>
                <template #cell-verified_at="{ row }">
                    <span v-if="row.type === 'subdomain'" class="text-muted">Not required</span>
                    <span v-else-if="row.verified_at" :title="row.verification_method ? `Verified via ${row.verification_method.toUpperCase()}` : undefined">{{ formatDate(row.verified_at) }}</span>
                    <span v-else class="text-muted">Not verified</span>
                </template>
                <template #cell-last_checked_at="{ row }">
                    <span v-if="row.last_checked_at" :title="formatDate(row.last_checked_at, { dateStyle: 'medium', timeStyle: 'short' })">{{ timeAgo(row.last_checked_at) }}</span>
                    <span v-else class="text-muted">—</span>
                </template>

                <template #actions="{ row }">
                    <Dropdown width="min-w-56">
                        <template #trigger>
                            <Button variant="ghost" size="sm" icon :aria-label="`Actions for ${row.host}`"><Ellipsis class="size-4" /></Button>
                        </template>
                        <DropdownItem v-if="row.status === 'active'" :icon="ArrowUpRight" :href="row.url" external>Open website</DropdownItem>
                        <DropdownItem :icon="Link2" :href="route('admin.agencies.domains.index', row.agency.id)">Manage this website’s domains</DropdownItem>
                        <DropdownItem v-if="row.dns" :icon="FileKey2" @select="dnsDomain = row">DNS records</DropdownItem>
                        <DropdownItem separator />
                        <DropdownItem v-if="actions.can(row).verify" :icon="RefreshCw" @select="actions.verify(row)">{{ row.status === 'failed' ? 'Check DNS again' : 'Verify now' }}</DropdownItem>
                        <DropdownItem v-if="actions.can(row).checkHttps" :icon="ShieldCheck" @select="actions.checkHttps(row)">Check HTTPS</DropdownItem>
                        <DropdownItem v-if="actions.can(row).makePrimary" :icon="Star" @select="actions.makePrimary(row)">Set as primary</DropdownItem>
                        <DropdownItem v-if="actions.can(row).enable" :icon="Power" @select="actions.setEnabled(row, true)">Enable</DropdownItem>
                        <DropdownItem v-if="actions.can(row).disable" :icon="CircleSlash" @select="actions.setEnabled(row, false)">Disable</DropdownItem>
                        <DropdownItem v-if="actions.can(row).remove" :icon="Trash2" tone="danger" @select="actions.remove(row)">Remove</DropdownItem>
                        <DropdownItem v-if="row.is_primary" disabled>Primary — choose another primary to disable</DropdownItem>
                    </Dropdown>
                </template>

                <template #empty>
                    <EmptyState :icon="Link2" :title="hasFilters ? 'No domains match these filters' : 'No domains yet'"
                                :description="hasFilters ? 'Try a different search or clear the filters.' : 'A managed subdomain is created with every website.'">
                        <Button v-if="hasFilters" variant="secondary" @click="table.reset()">Clear filters</Button>
                    </EmptyState>
                </template>
            </DataTable>

            <div class="border-t border-line"><Pagination :meta="domains" :only="ONLY" /></div>
        </div>

        <!-- Add custom domain -->
        <Modal v-model:open="addOpen" title="Add custom domain" description="The domain is added as pending. It starts serving the website only after its DNS record has been verified." size="sm">
            <form id="add-domain" class="space-y-4" @submit.prevent="submitAdd">
                <Field label="Website" :error="addForm.errors.agency_id" required v-slot="f">
                    <Select v-model="addForm.agency_id" :options="agencies" placeholder="Choose a website…" v-bind="f" />
                </Field>
                <Field label="Domain name" :error="addForm.errors.host" required v-slot="f" :hint="`For example www.example.com. Hostnames under ${platform.base_domain} are managed subdomains.`">
                    <Input v-model="addForm.host" v-bind="f" placeholder="www.example.com" autocomplete="off" spellcheck="false" autocapitalize="none" inputmode="url" />
                </Field>
            </form>
            <template #footer>
                <Button variant="secondary" @click="addOpen = false">Cancel</Button>
                <Button type="submit" form="add-domain" variant="primary" :loading="addForm.processing">Add domain</Button>
            </template>
        </Modal>

        <!-- DNS records -->
        <Modal v-model:open="dnsOpen" :title="dnsDomain ? `DNS records for ${dnsDomain.host}` : 'DNS records'" description="Create these records at the DNS provider of the domain. Changes can take up to 48 hours to propagate." size="md">
            <template v-if="dnsDomain">
                <DnsInstructions :domain="dnsDomain" />
            </template>
            <template #footer>
                <Button variant="secondary" @click="dnsDomain = null">Close</Button>
                <Button v-if="dnsDomain && actions.can(dnsDomain).verify" variant="primary" @click="actions.verify(dnsDomain); dnsDomain = null"><RefreshCw class="size-4" /> Verify now</Button>
            </template>
        </Modal>
    </AdminLayout>
</template>
