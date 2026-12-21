<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import { Archive, ArrowRight, CircleAlert, CircleCheck, Copy, Eye, FileStack, Globe, Inbox, Link2, Package, Pause, RefreshCw, Rocket, Trash2, Undo2, Users } from '@lucide/vue';
import { computed } from 'vue';
import AreaChart from '@/Components/charts/AreaChart.vue';
import AgencyHeader, { type AgencySummary } from '@/Components/layout/AgencyHeader.vue';
import Avatar from '@/Components/ui/Avatar.vue';
import Badge from '@/Components/ui/Badge.vue';
import Button from '@/Components/ui/Button.vue';
import Card from '@/Components/ui/Card.vue';
import CopyButton from '@/Components/ui/CopyButton.vue';
import EmptyState from '@/Components/ui/EmptyState.vue';
import StatCard from '@/Components/ui/StatCard.vue';
import StatusBadge from '@/Components/ui/StatusBadge.vue';
import { useConfirm } from '@/composables/useConfirm';
import { usePermissions } from '@/composables/usePermissions';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { hasRoute, route } from '@/lib/route';
import { formatDate, timeAgo } from '@/lib/utils';
import type { Option } from '@/types';

const props = defineProps<{
    agency: AgencySummary;
    profile: {
        tagline: string | null; short_description: string | null; email: string | null; phone: string | null; whatsapp: string | null; address: string | null;
        created_at: string; published_at: string | null; created_by: string | null; cloned_from: string | null; share_preview_url: string | null;
    };
    destinations: Array<{ id: number; name: string; is_primary: boolean }>;
    domains: Array<{ id: number; host: string; type: string; status: string; is_primary: boolean }>;
    stats: { packages: number; pages_published: number; pages_total: number; leads_total: number; leads_open: number; inquiries_30d: number; views_30d: number };
    trend: Array<{ label: string; value: number }>;
    pages: Array<{ id: number; title: string; path: string; type: string; status: string; requires_review: boolean; has_unpublished_changes: boolean }>;
    recentLeads: Array<{ id: number; name: string; email: string | null; status: string; created_at: string }>;
    publishProblems: string[];
    statuses: Option<string>[];
}>();

const { can } = usePermissions();
const confirm = useConfirm();

const status = computed(() => props.agency.status);
const reviewPages = computed(() => props.pages.filter((page) => page.requires_review));

function setStatus(next: string): void {
    router.patch(route('admin.agencies.status', props.agency.id), { status: next }, { preserveScroll: true });
}

async function guarded(next: string, title: string, message: string, label: string): Promise<void> {
    if (await confirm({ title, message, confirmLabel: label, tone: 'danger' })) setStatus(next);
}

async function resetPreviewLink(): Promise<void> {
    if (await confirm({ title: 'Reset the preview link?', message: 'Every preview link shared so far stops working immediately. A new link is generated.', confirmLabel: 'Reset link', tone: 'danger' })) {
        router.post(route('admin.agencies.preview-token', props.agency.id), {}, { preserveScroll: true });
    }
}

async function destroy(): Promise<void> {
    const ok = await confirm({
        title: `Delete ${props.agency.name}?`, tone: 'danger', confirmLabel: 'Delete website', requireText: props.agency.slug,
        message: 'The website is removed and its web address is released. Leads and quotations are retained for your records.',
    });
    if (ok) router.delete(route('admin.agencies.destroy', props.agency.id));
}

const STATUS_HELP: Record<string, string> = {
    draft: 'Being set up. Only visible in the dashboard preview or through a secret preview link.',
    preview: 'Ready for client review through the secret preview link. Not public and never indexed.',
    published: 'Live on its domain and visible to everyone.',
    suspended: 'Temporarily offline. Visitors see an “unavailable” notice; all content and leads are kept.',
    archived: 'Retired. Nothing is served, but the website can be restored to draft at any time.',
};
</script>

<template>
    <AdminLayout :title="agency.name" :breadcrumbs="[{ label: 'All Agency Websites', href: route('admin.agencies.index') }, { label: agency.name }]">
        <AgencyHeader :agency="agency" current="overview" />

        <div class="grid gap-6 xl:grid-cols-3">
            <div class="space-y-6 xl:col-span-2">
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <StatCard label="Page views (30d)" :value="stats.views_30d" :icon="Eye" />
                    <StatCard label="Inquiries (30d)" :value="stats.inquiries_30d" :icon="Inbox" :href="hasRoute('admin.inquiries.index') ? route('admin.inquiries.index', { agency: agency.id }) : undefined" />
                    <StatCard label="Open leads" :value="stats.leads_open" :icon="Users" :hint="`${stats.leads_total} in total`" :href="hasRoute('admin.leads.index') ? route('admin.leads.index', { agency: agency.id }) : undefined" />
                    <StatCard label="Packages" :value="stats.packages" :icon="Package" :href="hasRoute('admin.agencies.packages.index') ? route('admin.agencies.packages.index', agency.id) : undefined" />
                </div>

                <Card title="Traffic" description="Page views over the last 30 days (aggregate, cookieless)" :padded="false">
                    <div class="px-3 pb-3 pt-4"><AreaChart :points="trend" unit="views" :height="200" /></div>
                </Card>

                <Card title="Pages" :description="`${stats.pages_published} of ${stats.pages_total} published`" :padded="false">
                    <template #actions>
                        <Button v-if="can('content.manage') && hasRoute('admin.agencies.pages.index')" variant="ghost" size="sm" :href="route('admin.agencies.pages.index', agency.id)">Manage pages <ArrowRight class="size-3.5" /></Button>
                    </template>
                    <ul class="divide-y divide-line">
                        <li v-for="page in pages" :key="page.id" class="flex flex-wrap items-center gap-x-3 gap-y-1 px-5 py-2.5">
                            <FileStack class="size-4 shrink-0 text-faint" aria-hidden="true" />
                            <span class="min-w-0 flex-1 truncate text-[13.5px] font-medium text-ink">{{ page.title }} <span class="ml-1 font-mono text-[11.5px] font-normal text-muted">{{ page.path }}</span></span>
                            <Badge v-if="page.requires_review" tone="warning" size="sm">Needs review</Badge>
                            <Badge v-else-if="page.has_unpublished_changes" tone="brand" size="sm">Unpublished changes</Badge>
                            <StatusBadge :status="page.status" size="sm" />
                        </li>
                    </ul>
                </Card>

                <Card title="Recent leads" :padded="false">
                    <template #actions>
                        <Button v-if="hasRoute('admin.leads.index')" variant="ghost" size="sm" :href="route('admin.leads.index', { agency: agency.id })">All leads <ArrowRight class="size-3.5" /></Button>
                    </template>
                    <ul v-if="recentLeads.length" class="divide-y divide-line">
                        <li v-for="lead in recentLeads" :key="lead.id">
                            <component :is="hasRoute('admin.leads.show') ? Link : 'div'" :href="hasRoute('admin.leads.show') ? route('admin.leads.show', lead.id) : undefined" class="flex items-center gap-3 px-5 py-3 transition hover:bg-canvas/70">
                                <Avatar :name="lead.name" />
                                <span class="min-w-0 flex-1"><span class="block truncate text-[13.5px] font-medium text-ink">{{ lead.name }}</span><span class="block truncate text-xs text-muted">{{ lead.email ?? 'No e-mail' }}</span></span>
                                <StatusBadge :status="lead.status" size="sm" />
                                <span class="hidden w-24 text-right text-xs text-muted sm:block">{{ timeAgo(lead.created_at) }}</span>
                            </component>
                        </li>
                    </ul>
                    <EmptyState v-else :icon="Users" title="No leads yet" description="Inquiries submitted on this website appear here — and only here." />
                </Card>
            </div>

            <div class="space-y-6">
                <!-- Status control -->
                <Card title="Website status">
                    <div class="flex items-center gap-2.5"><StatusBadge :status="status" /><span class="text-[13px] text-muted">{{ profile.published_at && status === 'published' ? `since ${formatDate(profile.published_at)}` : '' }}</span></div>
                    <p class="mt-2 text-[13px] leading-relaxed text-body">{{ STATUS_HELP[status] }}</p>

                    <div v-if="status !== 'published' && status !== 'archived'" class="mt-4 rounded-lg border px-3.5 py-3" :class="publishProblems.length ? 'border-warning/30 bg-warning-soft' : 'border-success/25 bg-success-soft'">
                        <p class="flex items-center gap-2 text-[13px] font-semibold text-ink">
                            <component :is="publishProblems.length ? CircleAlert : CircleCheck" class="size-4" :class="publishProblems.length ? 'text-warning' : 'text-success'" />
                            {{ publishProblems.length ? 'Not ready to go live' : 'Ready to go live' }}
                        </p>
                        <ul v-if="publishProblems.length" class="mt-1.5 list-disc space-y-0.5 pl-5 text-[13px] text-body"><li v-for="problem in publishProblems" :key="problem">{{ problem }}</li></ul>
                        <p v-else class="mt-1 text-[13px] text-body">Domain routing, theme and homepage checks all pass.</p>
                    </div>

                    <div v-if="can('agencies.publish')" class="mt-4 grid gap-2">
                        <Button v-if="status !== 'published' && status !== 'archived'" variant="accent" block :disabled="publishProblems.length > 0" @click="setStatus('published')"><Rocket class="size-4" /> Publish website</Button>
                        <Button v-if="status === 'draft'" variant="secondary" block @click="setStatus('preview')"><Eye class="size-4" /> Mark as ready for preview</Button>
                        <Button v-if="status === 'preview' || status === 'published'" variant="secondary" block @click="status === 'published' ? guarded('draft', 'Unpublish this website?', 'It goes offline immediately and returns to draft. Nothing is deleted.', 'Unpublish') : setStatus('draft')"><Undo2 class="size-4" /> {{ status === 'published' ? 'Unpublish (back to draft)' : 'Back to draft' }}</Button>
                        <Button v-if="status === 'published'" variant="secondary" block @click="guarded('suspended', 'Suspend this website?', 'Visitors will see a temporary-unavailable notice until you publish it again.', 'Suspend')"><Pause class="size-4" /> Suspend</Button>
                        <Button v-if="status === 'suspended'" variant="secondary" block @click="setStatus('draft')"><Undo2 class="size-4" /> Move to draft</Button>
                        <Button v-if="status === 'archived'" variant="secondary" block @click="setStatus('draft')"><Undo2 class="size-4" /> Restore to draft</Button>
                        <Button v-if="status !== 'archived'" variant="ghost" block @click="guarded('archived', 'Archive this website?', 'It stops being served and leaves the default list. Content, packages and leads are kept and it can be restored.', 'Archive')"><Archive class="size-4" /> Archive</Button>
                        <Button v-if="status === 'archived' && can('agencies.delete')" variant="danger" block @click="destroy"><Trash2 class="size-4" /> Delete website</Button>
                    </div>
                </Card>

                <!-- Legal pages needing review -->
                <div v-if="reviewPages.length" class="rounded-lg border border-warning/30 bg-warning-soft p-4">
                    <p class="flex items-center gap-2 text-[13.5px] font-semibold text-ink"><CircleAlert class="size-4 text-warning" /> {{ reviewPages.length }} legal {{ reviewPages.length === 1 ? 'page needs' : 'pages need' }} your content</p>
                    <p class="mt-1 text-[13px] text-body">{{ reviewPages.map((page) => page.title).join(', ') }} — generated as unpublished placeholders. Add your own reviewed text, then publish them.</p>
                </div>

                <!-- URLs -->
                <Card title="Addresses">
                    <dl class="space-y-4 text-[13px]">
                        <div>
                            <dt class="eyebrow">Website URL</dt>
                            <dd class="mt-1 flex items-center justify-between gap-2"><span class="min-w-0 truncate font-mono text-[12.5px] text-ink">{{ agency.url }}</span><CopyButton v-if="agency.url" :text="agency.url" label="Copy" /></dd>
                        </div>
                        <div v-if="profile.share_preview_url">
                            <dt class="eyebrow">Secret preview link</dt>
                            <dd class="mt-1 flex items-center justify-between gap-2"><span class="min-w-0 truncate font-mono text-[12.5px] text-muted">{{ profile.share_preview_url }}</span><CopyButton :text="profile.share_preview_url" label="Copy" /></dd>
                            <dd class="mt-1.5 flex items-center justify-between gap-2 text-xs text-muted">
                                <span>Lets anyone with the link view the unpublished site for 2 hours.</span>
                                <button type="button" class="inline-flex shrink-0 items-center gap-1 font-medium text-ink hover:underline" @click="resetPreviewLink"><RefreshCw class="size-3" /> Reset</button>
                            </dd>
                        </div>
                        <div>
                            <dt class="eyebrow">Domains</dt>
                            <dd v-for="domain in domains" :key="domain.id" class="mt-1.5 flex items-center gap-2">
                                <Link2 class="size-3.5 shrink-0 text-faint" /><span class="min-w-0 flex-1 truncate font-mono text-[12.5px] text-ink">{{ domain.host }}</span>
                                <Badge v-if="domain.is_primary" size="sm" tone="dark">Primary</Badge><StatusBadge :status="domain.status" size="sm" />
                            </dd>
                            <dd v-if="can('domains.manage') && hasRoute('admin.agencies.domains.index')" class="mt-2"><Link :href="route('admin.agencies.domains.index', agency.id)" class="text-xs font-medium text-brand-600 hover:underline">Connect a custom domain</Link></dd>
                        </div>
                    </dl>
                </Card>

                <!-- Profile -->
                <Card title="Agency profile">
                    <template #actions><Button v-if="can('agencies.update')" variant="ghost" size="sm" :href="route('admin.agencies.edit', agency.id)">Edit</Button></template>
                    <dl class="space-y-3 text-[13px]">
                        <div v-if="profile.tagline"><dt class="text-xs text-muted">Tagline</dt><dd class="mt-0.5 text-ink">{{ profile.tagline }}</dd></div>
                        <div><dt class="text-xs text-muted">Destinations</dt><dd class="mt-1 flex flex-wrap gap-1.5"><Badge v-for="destination in destinations" :key="destination.id" :tone="destination.is_primary ? 'brand' : 'neutral'">{{ destination.name }}</Badge></dd></div>
                        <div>
                            <dt class="text-xs text-muted">Contact details shown on the website</dt>
                            <dd class="mt-0.5 text-ink">
                                <template v-if="profile.email || profile.phone || profile.whatsapp || profile.address">
                                    <span v-for="value in [profile.email, profile.phone, profile.whatsapp, profile.address].filter(Boolean)" :key="String(value)" class="block">{{ value }}</span>
                                </template>
                                <span v-else class="text-muted">None provided — contact blocks are hidden on the website.</span>
                            </dd>
                        </div>
                        <div class="grid grid-cols-2 gap-3 border-t border-line pt-3">
                            <div><dt class="text-xs text-muted">Created</dt><dd class="mt-0.5 text-ink">{{ formatDate(profile.created_at) }}</dd></div>
                            <div><dt class="text-xs text-muted">Created by</dt><dd class="mt-0.5 truncate text-ink">{{ profile.created_by ?? '—' }}</dd></div>
                            <div v-if="profile.cloned_from" class="col-span-2"><dt class="text-xs text-muted">Cloned from</dt><dd class="mt-0.5 text-ink">{{ profile.cloned_from }}</dd></div>
                        </div>
                    </dl>
                    <template v-if="can('agencies.create') && hasRoute('admin.agencies.clone')" #footer>
                        <Button variant="secondary" size="sm" :href="route('admin.agencies.clone', agency.id)"><Copy class="size-4" /> Clone this website</Button>
                    </template>
                </Card>
            </div>
        </div>
    </AdminLayout>
</template>
