<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowRight, FileText, Globe, Inbox, MapPinned, Package, Rocket, Sparkles, Users } from '@lucide/vue';
import { computed, ref } from 'vue';
import AreaChart from '@/Components/charts/AreaChart.vue';
import BarList from '@/Components/charts/BarList.vue';
import Donut from '@/Components/charts/Donut.vue';
import Avatar from '@/Components/ui/Avatar.vue';
import Button from '@/Components/ui/Button.vue';
import Card from '@/Components/ui/Card.vue';
import EmptyState from '@/Components/ui/EmptyState.vue';
import PageHeader from '@/Components/ui/PageHeader.vue';
import StatCard from '@/Components/ui/StatCard.vue';
import StatusBadge from '@/Components/ui/StatusBadge.vue';
import { usePermissions } from '@/composables/usePermissions';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { hasRoute, route } from '@/lib/route';
import { timeAgo } from '@/lib/utils';

const props = defineProps<{
    stats: {
        agencies_total: number; agencies_published: number; agencies_draft: number; destinations_active: number; packages_total: number;
        inquiries_total: number; inquiries_30d: number; inquiries_change: number | null; quotation_requests: number; leads_open: number;
    };
    statusBreakdown: Array<{ status: string; label: string; count: number }>;
    trend: Array<{ label: string; views: number; inquiries: number }>;
    leadPipeline: Array<{ status: string; label: string; count: number }>;
    recentLeads: Array<{ id: number; name: string; email: string | null; status: string; agency: string | null; package: string | null; created_at: string }>;
    topAgencies: Array<{ label: string; value: number; sublabel: string; href: string | null }>;
    topPackages: Array<{ label: string; value: number; sublabel: string; href: string | null }>;
    activity: Array<{ id: number; description: string; action: string; user: string; created_at: string }>;
    needsAttention: Array<{ tone: string; title: string; text: string }>;
}>();

const { can, user } = usePermissions();
const metric = ref<'views' | 'inquiries'>('views');

const chartPoints = computed(() => props.trend.map((day) => ({ label: day.label, value: day[metric.value] })));
const totals = computed(() => ({
    views: props.trend.reduce((sum, day) => sum + day.views, 0),
    inquiries: props.trend.reduce((sum, day) => sum + day.inquiries, 0),
}));

const STATUS_COLORS: Record<string, string> = {
    published: 'var(--color-success)', draft: 'var(--color-faint)', preview: 'var(--color-violet)', suspended: 'var(--color-warning)', archived: 'var(--color-ink)',
};
const donut = computed(() => props.statusBreakdown.map((row) => ({ label: row.label, value: row.count, color: STATUS_COLORS[row.status] })));

const pipelineMax = computed(() => Math.max(1, ...props.leadPipeline.map((row) => row.count)));
const greeting = computed(() => {
    const hour = new Date().getHours();
    return hour < 12 ? 'Good morning' : hour < 18 ? 'Good afternoon' : 'Good evening';
});

const attentionTone: Record<string, string> = {
    warning: 'border-warning/30 bg-warning-soft text-warning', info: 'border-info/25 bg-info-soft text-info', brand: 'border-brand-300/60 bg-brand-50 text-brand-700',
};
</script>

<template>
    <AdminLayout title="Overview">
        <PageHeader :title="`${greeting}, ${user?.name.split(' ')[0] ?? ''}`" description="Everything happening across your agency websites, catalogue and sales pipeline.">
            <template #actions>
                <Button v-if="can('agencies.view') && hasRoute('admin.agencies.index')" variant="secondary" :href="route('admin.agencies.index')"><Globe class="size-4" /> All websites</Button>
                <Button v-if="can('agencies.create') && hasRoute('admin.wizard.create')" variant="accent" :href="route('admin.wizard.create')"><Sparkles class="size-4" /> Create website</Button>
            </template>
        </PageHeader>

        <!-- Needs attention -->
        <ul v-if="needsAttention.length" class="mb-6 grid gap-3 lg:grid-cols-3">
            <li v-for="item in needsAttention" :key="item.title" class="rounded-lg border px-4 py-3" :class="attentionTone[item.tone]">
                <p class="text-[13px] font-semibold">{{ item.title }}</p>
                <p class="mt-0.5 text-xs leading-relaxed text-body">{{ item.text }}</p>
            </li>
        </ul>

        <!-- Summary widgets -->
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <StatCard label="Agency websites" :value="stats.agencies_total" :icon="Globe" :hint="`${stats.agencies_published} published · ${stats.agencies_draft} draft`" :href="hasRoute('admin.agencies.index') ? route('admin.agencies.index') : undefined" />
            <StatCard label="Published websites" :value="stats.agencies_published" :icon="Rocket" :hint="stats.agencies_total ? `${Math.round((stats.agencies_published / stats.agencies_total) * 100)}% of all websites` : 'No websites yet'" />
            <StatCard label="Total inquiries" :value="stats.inquiries_total" :icon="Inbox" :change="stats.inquiries_change" :hint="`${stats.inquiries_30d} in the last 30 days`" :href="hasRoute('admin.inquiries.index') ? route('admin.inquiries.index') : undefined" />
            <StatCard label="Open leads" :value="stats.leads_open" :icon="Users" hint="Not yet converted or closed" :href="hasRoute('admin.leads.index') ? route('admin.leads.index') : undefined" />
            <StatCard label="Draft websites" :value="stats.agencies_draft" :icon="FileText" hint="In draft or preview" />
            <StatCard label="Active destinations" :value="stats.destinations_active" :icon="MapPinned" hint="In the master catalogue" :href="hasRoute('admin.destinations.index') ? route('admin.destinations.index') : undefined" />
            <StatCard label="Travel packages" :value="stats.packages_total" :icon="Package" hint="Shared across all websites" :href="hasRoute('admin.packages.index') ? route('admin.packages.index') : undefined" />
            <StatCard label="Quotation requests" :value="stats.quotation_requests" :icon="FileText" hint="Submitted through websites" />
        </div>

        <div class="mt-6 grid gap-6 xl:grid-cols-3">
            <!-- Traffic & inquiries -->
            <Card class="xl:col-span-2" :padded="false">
                <template #header>
                    <div>
                        <h2 class="text-[15px] font-semibold text-ink">Website activity</h2>
                        <p class="mt-0.5 text-[13px] text-muted">Last 30 days across {{ can('agencies.view') ? 'your' : 'assigned' }} websites</p>
                    </div>
                </template>
                <template #actions>
                    <div class="inline-flex rounded-md bg-sunken p-0.5 text-[12.5px] font-medium" role="group" aria-label="Chart metric">
                        <button v-for="option in (['views', 'inquiries'] as const)" :key="option" type="button" class="rounded-[5px] px-2.5 py-1 capitalize transition"
                                :class="metric === option ? 'bg-surface text-ink shadow-card' : 'text-muted hover:text-ink'" :aria-pressed="metric === option" @click="metric = option">
                            {{ option === 'views' ? 'Page views' : 'Inquiries' }}
                        </button>
                    </div>
                </template>
                <div class="flex gap-8 px-5 pt-4">
                    <div><p class="text-xs text-muted">Page views</p><p class="mt-0.5 text-xl font-semibold tabular-nums text-ink">{{ totals.views.toLocaleString('en') }}</p></div>
                    <div><p class="text-xs text-muted">Inquiries</p><p class="mt-0.5 text-xl font-semibold tabular-nums text-ink">{{ totals.inquiries.toLocaleString('en') }}</p></div>
                </div>
                <div class="px-3 pb-3 pt-2">
                    <AreaChart :points="chartPoints" :unit="metric === 'views' ? 'views' : 'inquiries'" :color="metric === 'views' ? 'var(--color-brand-500)' : 'var(--color-info)'" />
                </div>
            </Card>

            <!-- Status -->
            <Card title="Website status" description="Draft · Preview · Published · Suspended · Archived">
                <Donut :segments="donut" center-label="Websites" />
            </Card>

            <!-- Top agencies -->
            <Card title="Top-performing websites" description="By page views, last 30 days">
                <BarList v-if="topAgencies.length" :items="topAgencies" unit="views" color="var(--color-brand-500)" />
                <EmptyState v-else :icon="Globe" title="No published websites yet" description="Publish a website to start collecting traffic." />
            </Card>

            <!-- Most viewed packages -->
            <Card title="Most viewed packages" description="Across all agency websites, last 30 days">
                <BarList v-if="topPackages.length" :items="topPackages" unit="views" />
                <EmptyState v-else :icon="Package" title="No package views yet" description="Views appear here once visitors open package pages." />
            </Card>

            <!-- Lead pipeline -->
            <Card title="Lead pipeline" description="Current status of every lead">
                <ul class="space-y-3">
                    <li v-for="row in leadPipeline" :key="row.status" class="flex items-center gap-3 text-[13px]">
                        <span class="w-28 shrink-0"><StatusBadge :status="row.status" size="sm" /></span>
                        <span class="h-1.5 min-w-0 flex-1 overflow-hidden rounded-full bg-sunken"><span class="block h-full rounded-full bg-ink/80 transition-[width] duration-700" :style="{ width: `${(row.count / pipelineMax) * 100}%` }" /></span>
                        <span class="w-8 text-right font-medium tabular-nums text-ink">{{ row.count }}</span>
                    </li>
                </ul>
            </Card>

            <!-- Recent leads -->
            <Card class="xl:col-span-2" title="Recent leads" :padded="false">
                <template #actions>
                    <Button v-if="hasRoute('admin.leads.index')" variant="ghost" size="sm" :href="route('admin.leads.index')">View all <ArrowRight class="size-3.5" /></Button>
                </template>
                <ul v-if="recentLeads.length" class="divide-y divide-line">
                    <li v-for="lead in recentLeads" :key="lead.id">
                        <component :is="hasRoute('admin.leads.show') ? Link : 'div'" :href="hasRoute('admin.leads.show') ? route('admin.leads.show', lead.id) : undefined" class="flex items-center gap-3 px-5 py-3 transition hover:bg-canvas/70">
                            <Avatar :name="lead.name" />
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-[13.5px] font-medium text-ink">{{ lead.name }}</p>
                                <p class="truncate text-xs text-muted">{{ lead.agency }}<template v-if="lead.package"> · {{ lead.package }}</template></p>
                            </div>
                            <StatusBadge :status="lead.status" size="sm" />
                            <span class="hidden w-24 shrink-0 text-right text-xs text-muted sm:block">{{ timeAgo(lead.created_at) }}</span>
                        </component>
                    </li>
                </ul>
                <EmptyState v-else :icon="Users" title="No leads yet" description="Leads are created automatically from website inquiries." />
            </Card>

            <!-- Recent system activity -->
            <Card title="Recent activity" :padded="false">
                <template #actions>
                    <Button v-if="can('audit.view') && hasRoute('admin.audit.index')" variant="ghost" size="sm" :href="route('admin.audit.index')">Audit log <ArrowRight class="size-3.5" /></Button>
                </template>
                <ol v-if="activity.length" class="px-5 py-4">
                    <li v-for="(entry, index) in activity" :key="entry.id" class="relative flex gap-3 pb-4 last:pb-0">
                        <span v-if="index < activity.length - 1" class="absolute left-[5px] top-4 h-full w-px bg-line" aria-hidden="true" />
                        <span class="relative mt-1.5 size-[11px] shrink-0 rounded-full border-2 border-surface bg-brand-400 ring-1 ring-line" aria-hidden="true" />
                        <div class="min-w-0">
                            <p class="text-[13px] leading-snug text-ink">{{ entry.description }}</p>
                            <p class="mt-0.5 text-xs text-muted">{{ entry.user }} · {{ timeAgo(entry.created_at) }}</p>
                        </div>
                    </li>
                </ol>
                <EmptyState v-else title="No activity recorded yet" description="Changes made in the dashboard appear here." />
            </Card>
        </div>
    </AdminLayout>
</template>
