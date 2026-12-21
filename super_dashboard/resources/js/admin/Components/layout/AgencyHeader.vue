<script setup lang="ts">
/**
 * Header shared by every agency-scoped page: identity, status, live / preview links,
 * a switcher to jump to another agency, and the agency's section tabs.
 *
 *   <AgencyHeader :agency="agency" current="branding" />
 *
 * `agency` is the array produced by App\Support\Admin\AgencyPresenter::summary().
 */
import { ArrowUpRight, ChevronsUpDown, Eye } from '@lucide/vue';
import { computed } from 'vue';
import Button from '@/Components/ui/Button.vue';
import CopyButton from '@/Components/ui/CopyButton.vue';
import StatusBadge from '@/Components/ui/StatusBadge.vue';
import Tabs, { type TabItem } from '@/Components/ui/Tabs.vue';
import { usePermissions } from '@/composables/usePermissions';
import { hasRoute, route } from '@/lib/route';

export interface AgencySummary {
    id: number;
    name: string;
    slug: string;
    status: string;
    status_label: string;
    is_demo: boolean;
    theme: { key: string; name: string } | null;
    host: string | null;
    url: string | null;
    preview_url: string;
    logo: string | null;
    icon?: string | null;
    tokens: Record<string, string>;
}

const props = defineProps<{
    agency: AgencySummary;
    current: 'overview' | 'details' | 'branding' | 'packages' | 'builder' | 'pages' | 'menus' | 'seo' | 'domains';
    /** Tool key used by the switcher so changing agency keeps you in the same tool. */
    tool?: string;
}>();

const { can } = usePermissions();

const tabs = computed<TabItem[]>(() => {
    const id = props.agency.id;
    const list: Array<TabItem & { route: string; permission: string }> = [
        { value: 'overview', label: 'Overview', route: 'admin.agencies.show', permission: 'agencies.view' },
        { value: 'details', label: 'Details', route: 'admin.agencies.edit', permission: 'agencies.update' },
        { value: 'branding', label: 'Branding', route: 'admin.agencies.branding.edit', permission: 'content.manage' },
        { value: 'packages', label: 'Packages', route: 'admin.agencies.packages.index', permission: 'agencies.update' },
        { value: 'builder', label: 'Homepage', route: 'admin.agencies.builder.home', permission: 'content.manage' },
        { value: 'pages', label: 'Pages', route: 'admin.agencies.pages.index', permission: 'content.manage' },
        { value: 'menus', label: 'Navigation', route: 'admin.agencies.menus.index', permission: 'content.manage' },
        { value: 'seo', label: 'SEO', route: 'admin.agencies.seo.edit', permission: 'seo.manage' },
        { value: 'domains', label: 'Domains', route: 'admin.agencies.domains.index', permission: 'domains.manage' },
    ];

    return list
        .filter((tab) => can(tab.permission) && hasRoute(tab.route))
        .map((tab) => ({ value: tab.value, label: tab.label, href: route(tab.route, id) }));
});

const switchUrl = computed(() => (props.tool && hasRoute('admin.go') ? route('admin.go', { tool: props.tool, pick: 1 }) : null));
</script>

<template>
    <div class="mb-6">
        <div class="flex flex-wrap items-center gap-x-5 gap-y-4">
            <span class="inline-grid size-12 shrink-0 place-items-center overflow-hidden rounded-xl ring-1 ring-line" :style="{ background: agency.tokens.header }">
                <img v-if="agency.icon" :src="agency.icon" alt="" class="size-full object-cover" />
                <img v-else-if="agency.logo" :src="agency.logo" alt="" class="max-h-8 max-w-10 object-contain" />
                <span v-else class="text-base font-semibold" :style="{ color: agency.tokens.accent }">{{ agency.name.charAt(0) }}</span>
            </span>
            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="truncate text-xl font-semibold tracking-tight text-ink sm:text-[22px]">{{ agency.name }}</h1>
                    <StatusBadge :status="agency.status" />
                    <span v-if="agency.is_demo" class="rounded-full border border-line-strong px-2 py-px text-[11px] font-medium text-muted" title="Demo sites are never indexed by search engines">Demo · noindex</span>
                </div>
                <div class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-[13px] text-muted">
                    <span v-if="agency.host" class="font-mono text-[12px]">{{ agency.host }}</span>
                    <CopyButton v-if="agency.url" :text="agency.url" label="Copy URL" />
                    <span v-if="agency.theme">· {{ agency.theme.name }}</span>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <Button v-if="switchUrl" variant="ghost" size="sm" :href="switchUrl"><ChevronsUpDown class="size-4" /> Switch agency</Button>
                <Button variant="secondary" size="sm" :href="agency.preview_url" external target="_blank" rel="noopener"><Eye class="size-4" /> Preview</Button>
                <Button v-if="agency.status === 'published' && agency.url" variant="primary" size="sm" :href="agency.url" external target="_blank" rel="noopener">
                    View website <ArrowUpRight class="size-4" />
                </Button>
            </div>
        </div>
        <Tabs :model-value="current" :tabs="tabs" class="mt-5" />
    </div>
</template>
