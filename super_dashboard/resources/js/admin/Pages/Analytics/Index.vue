<script setup lang="ts">
/**
 * Website Analytics: aggregate page views (cookieless counters) and what visitors submitted.
 * Nothing here is estimated – periods without traffic show as empty.
 */
import { Link } from '@inertiajs/vue3';
import { ChartNoAxesCombined, Eye, FileText, Globe, Inbox, Package, Percent, ShieldCheck } from '@lucide/vue';
import { computed, ref } from 'vue';
import AreaChart from '@/Components/charts/AreaChart.vue';
import BarList from '@/Components/charts/BarList.vue';
import Card from '@/Components/ui/Card.vue';
import DataTable, { type Column } from '@/Components/ui/DataTable.vue';
import EmptyState from '@/Components/ui/EmptyState.vue';
import PageHeader from '@/Components/ui/PageHeader.vue';
import Pagination from '@/Components/ui/Pagination.vue';
import Select from '@/Components/ui/Select.vue';
import StatCard from '@/Components/ui/StatCard.vue';
import StatusBadge from '@/Components/ui/StatusBadge.vue';
import { useTable } from '@/composables/useTable';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { route } from '@/lib/route';
import { formatDate, formatNumber } from '@/lib/utils';
import type { Option, Paginated, TableFilters } from '@/types';

interface Filters extends TableFilters {
    range: string | null;
    agency: string | null;
}

interface Kpi<T = number> {
    value: T;
    change: number | null;
}

interface WebsiteRow {
    id: number;
    name: string;
    host: string | null;
    status: string;
    views: number;
    inquiries: number;
    leads: number;
    conversion: number | null;
    href: string;
}

const props = defineProps<{
    filters: Filters;
    ranges: Option<string>[];
    agencies: Option<number>[];
    selectedAgency: { id: number; name: string } | null;
    period: { days: number; from: string; to: string; previous_from: string; previous_to: string };
    kpis: { views: Kpi; inquiries: Kpi; quotation_requests: Kpi; conversion: Kpi<number | null> };
    trend: Array<{ label: string; date: string; views: number; inquiries: number }>;
    topPages: Array<{ label: string; value: number; sublabel: string | null; href: string | null }>;
    topPackages: Array<{ label: string; value: number; sublabel: string | null; href: string | null }>;
    websites: Paginated<WebsiteRow>;
}>();

const table = useTable<Filters>(route('admin.analytics.index'), props.filters);

const agencyFilter = computed({
    get: () => (table.filters.agency ? Number(table.filters.agency) : null),
    set: (value: number | string | null) => (table.filters.agency = value === null ? null : String(value)),
});

const metric = ref<'views' | 'inquiries'>('views');
const chartPoints = computed(() => props.trend.map((day) => ({ label: day.label, value: day[metric.value] })));

const hasTraffic = computed(() => props.kpis.views.value > 0);
const hasActivity = computed(() => hasTraffic.value || props.kpis.inquiries.value > 0);
const previousLabel = computed(() => `vs previous ${props.period.days} days`);
const scopeLabel = computed(() => props.selectedAgency?.name ?? (props.agencies.length === 1 ? props.agencies[0].label : `${props.agencies.length} websites`));

const percent = (value: number | null): string => (value === null ? '—' : `${new Intl.NumberFormat('en', { maximumFractionDigits: 2 }).format(value)}%`);

const conversionHint = computed(() => {
    const { value, change } = props.kpis.conversion;
    if (value === null) return 'No page views in this period';
    if (change === null) return 'Inquiries ÷ page views';
    return `${change > 0 ? '+' : ''}${new Intl.NumberFormat('en', { maximumFractionDigits: 2 }).format(change)} pts ${previousLabel.value}`;
});

const columns: Column[] = [
    { key: 'name', label: 'Website', sortable: true },
    { key: 'views', label: 'Page views', sortable: true, align: 'right' },
    { key: 'inquiries', label: 'Inquiries', sortable: true, align: 'right' },
    { key: 'conversion', label: 'Conversion', sortable: true, align: 'right' },
    { key: 'leads', label: 'New leads', sortable: true, align: 'right' },
];

const maxViews = computed(() => Math.max(1, ...props.websites.data.map((row) => row.views)));
</script>

<template>
    <AdminLayout title="Website Analytics" :breadcrumbs="[{ label: 'Website Analytics' }]">
        <PageHeader title="Website Analytics" :description="`Traffic and inquiries for ${scopeLabel}, ${formatDate(period.from, { day: 'numeric', month: 'short' })} – ${formatDate(period.to)}.`">
            <template #actions>
                <Select v-model="agencyFilter" :options="agencies" :placeholder="agencies.length === 1 ? undefined : 'All websites'" class="w-52" size="sm" aria-label="Website" />
                <div class="inline-flex rounded-md bg-sunken p-0.5 text-[12.5px] font-medium" role="group" aria-label="Date range">
                    <button v-for="option in ranges" :key="option.value" type="button" class="rounded-[5px] px-3 py-1.5 transition"
                            :class="table.filters.range === option.value ? 'bg-surface text-ink shadow-card' : 'text-muted hover:text-ink'" :aria-pressed="table.filters.range === option.value" @click="table.filters.range = option.value">
                        {{ option.value }} days
                    </button>
                </div>
            </template>
        </PageHeader>

        <p class="mb-6 flex items-start gap-2 rounded-lg border border-line bg-surface px-4 py-3 text-[13px] leading-relaxed text-muted shadow-card">
            <ShieldCheck class="mt-0.5 size-4 shrink-0 text-success" aria-hidden="true" />
            <span><span class="font-medium text-ink">Privacy-friendly by design.</span> Page views are aggregate, cookieless counters — one number per website, day and page. No cookies, IP addresses or visitor profiles are stored, and known bots and previews are not counted.</span>
        </p>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <StatCard label="Page views" :value="kpis.views.value" :icon="Eye" :change="kpis.views.change" :hint="kpis.views.change === null ? `Last ${period.days} days` : previousLabel" />
            <StatCard label="Inquiries" :value="kpis.inquiries.value" :icon="Inbox" :change="kpis.inquiries.change" :hint="kpis.inquiries.change === null ? 'All inquiry types' : previousLabel" />
            <StatCard label="Quotation requests" :value="kpis.quotation_requests.value" :icon="FileText" :change="kpis.quotation_requests.change" :hint="kpis.quotation_requests.change === null ? 'Included in inquiries' : previousLabel" />
            <StatCard label="Conversion rate" :value="percent(kpis.conversion.value)" :icon="Percent" :hint="conversionHint" />
        </div>

        <div class="mt-6 grid gap-6 xl:grid-cols-3">
            <Card class="xl:col-span-3" :padded="false">
                <template #header>
                    <div>
                        <h2 class="text-[15px] font-semibold text-ink">{{ metric === 'views' ? 'Page views over time' : 'Inquiries over time' }}</h2>
                        <p class="mt-0.5 text-[13px] text-muted">Daily totals, last {{ period.days }} days</p>
                    </div>
                </template>
                <template #actions>
                    <div class="inline-flex rounded-md bg-sunken p-0.5 text-[12.5px] font-medium" role="group" aria-label="Chart metric">
                        <button v-for="option in (['views', 'inquiries'] as const)" :key="option" type="button" class="rounded-[5px] px-2.5 py-1 transition"
                                :class="metric === option ? 'bg-surface text-ink shadow-card' : 'text-muted hover:text-ink'" :aria-pressed="metric === option" @click="metric = option">
                            {{ option === 'views' ? 'Page views' : 'Inquiries' }}
                        </button>
                    </div>
                </template>
                <div v-if="hasActivity" class="px-3 pb-3 pt-4">
                    <AreaChart :points="chartPoints" :height="260" :unit="metric === 'views' ? 'views' : 'inquiries'" :color="metric === 'views' ? 'var(--color-brand-500)' : 'var(--color-info)'" />
                </div>
                <EmptyState v-else :icon="ChartNoAxesCombined" title="No traffic recorded in this period" description="Page views are counted from the moment a website is published and visited. Nothing is estimated or back-filled." />
            </Card>

            <Card title="Top pages" :description="selectedAgency ? 'Most viewed paths on this website' : 'Most viewed paths across websites'" class="xl:col-span-2">
                <BarList v-if="topPages.length" :items="topPages" unit="views" color="var(--color-brand-500)" />
                <EmptyState v-else :icon="Globe" title="No page views yet" description="The most visited pages appear here once visitors arrive." />
            </Card>

            <Card title="Most viewed packages" description="Package detail pages">
                <BarList v-if="topPackages.length" :items="topPackages" unit="views" />
                <EmptyState v-else :icon="Package" title="No package views yet" description="Views appear once visitors open a package page." />
            </Card>

            <Card class="xl:col-span-3" title="Website comparison" :description="`Per website, last ${period.days} days. Conversion = inquiries ÷ page views.`" :padded="false">
                <DataTable :rows="websites.data" :columns="columns" :sort="table.filters.sort ?? 'views'" :direction="table.filters.sort ? table.filters.direction : 'desc'" @sort="table.sortBy">
                    <template #cell-name="{ row }">
                        <Link :href="row.href" class="group/link block min-w-0">
                            <span class="flex items-center gap-2">
                                <span class="truncate font-medium text-ink group-hover/link:underline">{{ row.name }}</span>
                                <StatusBadge v-if="row.status !== 'published'" :status="row.status" size="sm" />
                            </span>
                            <span class="block truncate font-mono text-[11.5px] text-muted">{{ row.host ?? '—' }}</span>
                        </Link>
                    </template>
                    <template #cell-views="{ row }">
                        <span class="inline-flex items-center justify-end gap-3">
                            <span class="hidden h-1.5 w-24 overflow-hidden rounded-full bg-sunken lg:block" aria-hidden="true"><span class="block h-full rounded-full bg-brand-400" :style="{ width: `${(row.views / maxViews) * 100}%` }" /></span>
                            {{ formatNumber(row.views) }}
                        </span>
                    </template>
                    <template #cell-inquiries="{ row }">{{ formatNumber(row.inquiries) }}</template>
                    <template #cell-conversion="{ row }">
                        <span :class="row.conversion === null && 'text-faint'" :title="row.conversion === null ? 'No page views in this period' : undefined">{{ percent(row.conversion) }}</span>
                    </template>
                    <template #cell-leads="{ row }">{{ formatNumber(row.leads) }}</template>
                    <template #empty>
                        <EmptyState :icon="Globe" title="No websites to compare" description="Websites you have access to appear here." />
                    </template>
                </DataTable>
                <div class="border-t border-line"><Pagination :meta="websites" /></div>
            </Card>
        </div>
    </AdminLayout>
</template>
