<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { ArrowUpRight, Check, CircleAlert, Copy, Eye, LayoutTemplate, Package, Palette, Pencil, Rocket, Sparkles } from '@lucide/vue';
import { ref } from 'vue';
import type { AgencySummary } from '@/Components/layout/AgencyHeader.vue';
import Button from '@/Components/ui/Button.vue';
import StatusBadge from '@/Components/ui/StatusBadge.vue';
import { usePermissions } from '@/composables/usePermissions';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { hasRoute, route } from '@/lib/route';
import { copyToClipboard } from '@/lib/utils';

const props = defineProps<{
    agency: AgencySummary;
    destinations: string[];
    counts: { packages: number; pages: number; pages_published: number };
    isLive: boolean;
    publishProblems: string[];
    sharePreviewUrl: string | null;
}>();

const { can } = usePermissions();
const copied = ref(false);
const publishing = ref(false);

async function copyUrl(): Promise<void> {
    if (props.agency.url && (await copyToClipboard(props.agency.url))) {
        copied.value = true;
        window.setTimeout(() => (copied.value = false), 2000);
    }
}

function publish(): void {
    publishing.value = true;
    router.patch(route('admin.agencies.status', props.agency.id), { status: 'published' }, { preserveScroll: true, onFinish: () => (publishing.value = false) });
}

const actions = [
    { label: 'Edit Website', description: 'Agency details and contact information', icon: Pencil, route: 'admin.agencies.edit', permission: 'agencies.update' },
    { label: 'Change Theme', description: 'Switch layout or adjust brand colours', icon: Palette, route: 'admin.agencies.branding.edit', permission: 'content.manage' },
    { label: 'Manage Packages', description: 'Order, featured flags and price overrides', icon: Package, route: 'admin.agencies.packages.index', permission: 'agencies.update' },
    { label: 'Homepage Builder', description: 'Rearrange and edit homepage sections', icon: LayoutTemplate, route: 'admin.agencies.builder.home', permission: 'content.manage' },
];
</script>

<template>
    <AdminLayout title="Website created" :breadcrumbs="[{ label: 'All Agency Websites', href: route('admin.agencies.index') }, { label: agency.name }]">
        <div class="mx-auto max-w-3xl py-4 sm:py-8">
            <div class="card overflow-hidden">
                <div class="relative overflow-hidden px-6 py-10 text-center sm:px-10" :style="{ background: agency.tokens.primary }">
                    <div class="pointer-events-none absolute inset-0 opacity-40" :style="{ background: `radial-gradient(60% 80% at 50% 0%, ${agency.tokens.accent}, transparent 70%)` }" aria-hidden="true" />
                    <span class="relative mx-auto inline-grid size-14 place-items-center rounded-full bg-white text-success shadow-pop"><Check class="size-7" :stroke-width="3" /></span>
                    <h1 class="relative mt-5 text-2xl font-semibold tracking-tight text-white sm:text-[28px]">Website Created Successfully</h1>
                    <p class="relative mt-1.5 text-[14px] text-white/75">
                        {{ isLive ? 'The website is live and serving visitors.' : 'The website has been generated as a private draft.' }}
                    </p>
                </div>

                <div class="space-y-6 p-6 sm:p-8">
                    <dl class="grid gap-x-8 gap-y-4 sm:grid-cols-2">
                        <div>
                            <dt class="eyebrow">Agency</dt>
                            <dd class="mt-1 flex items-center gap-2.5 text-[15px] font-semibold text-ink">{{ agency.name }} <StatusBadge :status="agency.status" size="sm" /></dd>
                        </div>
                        <div>
                            <dt class="eyebrow">Theme</dt>
                            <dd class="mt-1 text-[15px] font-semibold text-ink">{{ agency.theme?.name }}</dd>
                        </div>
                        <div>
                            <dt class="eyebrow">Destinations</dt>
                            <dd class="mt-1 text-[14px] text-body">{{ destinations.join(', ') }}</dd>
                        </div>
                        <div>
                            <dt class="eyebrow">Generated</dt>
                            <dd class="mt-1 text-[14px] text-body">{{ counts.packages }} packages · {{ counts.pages }} pages ({{ counts.pages_published }} published)</dd>
                        </div>
                    </dl>

                    <div>
                        <p class="eyebrow mb-1.5">Website URL</p>
                        <div class="flex items-stretch gap-2">
                            <a v-if="isLive && agency.url" :href="agency.url" target="_blank" rel="noopener" class="flex min-w-0 flex-1 items-center rounded-lg border border-line-strong bg-canvas px-4 font-mono text-[14px] font-medium text-ink hover:border-ink">
                                <span class="truncate">{{ agency.url }}</span>
                            </a>
                            <span v-else class="flex min-w-0 flex-1 items-center rounded-lg border border-dashed border-line-strong bg-canvas px-4 font-mono text-[14px] text-muted"><span class="truncate">{{ agency.url }}</span></span>
                            <Button variant="secondary" size="lg" @click="copyUrl"><component :is="copied ? Check : Copy" class="size-4" :class="copied && 'text-success'" /> {{ copied ? 'Copied' : 'Copy Website URL' }}</Button>
                        </div>
                        <p v-if="!isLive" class="mt-2 text-[13px] text-muted">This address is reserved for the agency and starts serving the site as soon as it is published.</p>
                    </div>

                    <div v-if="!isLive" class="rounded-lg border border-warning/30 bg-warning-soft p-4">
                        <p class="flex items-center gap-2 text-[13.5px] font-semibold text-ink"><CircleAlert class="size-4 text-warning" /> Not live yet</p>
                        <ul v-if="publishProblems.length" class="mt-2 list-disc space-y-1 pl-5 text-[13px] text-body">
                            <li v-for="problem in publishProblems" :key="problem">{{ problem }}</li>
                        </ul>
                        <p v-else class="mt-1 text-[13px] text-body">Everything is ready. Review the preview, then publish when you are happy with it.</p>
                        <div class="mt-3 flex flex-wrap gap-2">
                            <Button v-if="can('agencies.publish') && !publishProblems.length" variant="primary" :loading="publishing" @click="publish"><Rocket class="size-4" /> Publish now</Button>
                            <Button variant="secondary" :href="agency.preview_url" external target="_blank" rel="noopener"><Eye class="size-4" /> Open preview</Button>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <Button v-if="isLive && agency.url" variant="accent" size="lg" :href="agency.url" external target="_blank" rel="noopener">View Website <ArrowUpRight class="size-4" /></Button>
                        <Button variant="secondary" size="lg" :href="route('admin.agencies.show', agency.id)">Open website overview</Button>
                        <Button variant="ghost" size="lg" :href="route('admin.wizard.create', { new: 1 })"><Sparkles class="size-4" /> Create another</Button>
                    </div>
                </div>

                <ul class="grid border-t border-line sm:grid-cols-2">
                    <template v-for="(action, index) in actions" :key="action.label">
                        <li v-if="can(action.permission) && hasRoute(action.route)" class="border-line" :class="[index % 2 === 0 && 'sm:border-r', index < 2 && 'border-b']">
                            <a :href="route(action.route, agency.id)" class="group flex items-center gap-3.5 p-5 transition hover:bg-canvas/70" @click.prevent="router.visit(route(action.route, agency.id))">
                                <span class="inline-grid size-10 shrink-0 place-items-center rounded-lg border border-line bg-surface text-muted transition group-hover:border-brand-300 group-hover:bg-brand-50 group-hover:text-brand-600"><component :is="action.icon" class="size-[18px]" /></span>
                                <span class="min-w-0">
                                    <span class="block text-[14px] font-semibold text-ink">{{ action.label }}</span>
                                    <span class="block truncate text-[13px] text-muted">{{ action.description }}</span>
                                </span>
                            </a>
                        </li>
                    </template>
                </ul>
            </div>
        </div>
    </AdminLayout>
</template>
