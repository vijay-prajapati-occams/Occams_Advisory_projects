<script setup lang="ts">
/**
 * Website Page Manager: every page of one agency website with its publication state,
 * plus create / settings / publish / duplicate / delete. Content is edited in the page builder.
 */
import { Link, router } from '@inertiajs/vue3';
import {
    ArrowUpRight, CopyPlus, Ellipsis, Eye, EyeOff, FilePlus2, Files, History, House, LayoutTemplate, Lock, Rocket, Settings2, Trash2, TriangleAlert, Undo2,
} from '@lucide/vue';
import { computed, ref } from 'vue';
import type { BuilderPage } from '@/Components/builder/types';
import AgencyHeader, { type AgencySummary } from '@/Components/layout/AgencyHeader.vue';
import Badge from '@/Components/ui/Badge.vue';
import Button from '@/Components/ui/Button.vue';
import DataTable, { type Column } from '@/Components/ui/DataTable.vue';
import Dropdown from '@/Components/ui/Dropdown.vue';
import DropdownItem from '@/Components/ui/DropdownItem.vue';
import EmptyState from '@/Components/ui/EmptyState.vue';
import Pagination from '@/Components/ui/Pagination.vue';
import SearchInput from '@/Components/ui/SearchInput.vue';
import Select from '@/Components/ui/Select.vue';
import StatusBadge from '@/Components/ui/StatusBadge.vue';
import Tabs from '@/Components/ui/Tabs.vue';
import { useConfirmAction } from '@/Components/builder/confirm';
import { useTable } from '@/composables/useTable';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { hasRoute, route } from '@/lib/route';
import { timeAgo } from '@/lib/utils';
import type { Option, Paginated, TableFilters } from '@/types';
import CreatePageModal from './Partials/CreatePageModal.vue';
import PageSettingsDrawer from './Partials/PageSettingsDrawer.vue';

interface PageRow extends BuilderPage {
    sections_count: number;
    edited_at: string | null;
}

interface Filters extends TableFilters {
    status: string | null;
    type: string | null;
    state: string | null;
}

const props = defineProps<{
    agency: AgencySummary;
    pages: Paginated<PageRow>;
    filters: Filters;
    types: Option<string>[];
    statuses: Option<string>[];
    counts: { total: number; published: number; draft: number; changes: number; review: number };
    reservedSlugs: string[];
    takenSlugs: string[];
    robotsOptions: Option<string>[];
}>();

const confirm = useConfirmAction();
const table = useTable<Filters>(route('admin.agencies.pages.index', props.agency.id), props.filters, { only: ['pages', 'filters', 'counts', 'takenSlugs'] });

const columns: Column[] = [
    { key: 'title', label: 'Page', sortable: true },
    { key: 'slug', label: 'Address', sortable: true },
    { key: 'type', label: 'Type', sortable: true },
    { key: 'status', label: 'Status', sortable: true },
    { key: 'changes', label: 'Needs attention' },
    { key: 'edited_at', label: 'Last edited', sortable: true },
];

/** One tab bar over the two server filters (status + state). */
const view = computed({
    get: () => (table.filters.state === 'changes' || table.filters.state === 'review' ? table.filters.state : (table.filters.status ?? '')),
    set: (value: string) => {
        const isState = value === 'changes' || value === 'review';
        table.filters.state = isState ? value : null;
        table.filters.status = isState ? null : value || null;
    },
});
const viewTabs = computed(() => [
    { value: '', label: 'All pages', count: props.counts.total },
    { value: 'published', label: 'Published', count: props.counts.published },
    { value: 'draft', label: 'Drafts', count: props.counts.draft },
    { value: 'changes', label: 'Unpublished changes', count: props.counts.changes },
    { value: 'review', label: 'Requires review', count: props.counts.review },
]);
const hasFilters = computed(() => Boolean(table.filters.search || table.filters.status || table.filters.type || table.filters.state));

const createOpen = ref(false);
const settingsOpen = ref(false);
const settingsId = ref<number | null>(null);
// Read from the live props so the drawer always shows the latest saved values.
const settingsPage = computed(() => props.pages.data.find((page) => page.id === settingsId.value) ?? null);

function openSettings(page: PageRow): void {
    settingsId.value = page.id;
    settingsOpen.value = true;
}

const action = (name: string, page: PageRow): string => route(`admin.agencies.pages.${name}`, [props.agency.id, page.id]);
const post = (name: string, page: PageRow): void => router.post(action(name, page), {}, { preserveScroll: true });

async function publish(page: PageRow): Promise<void> {
    const live = page.status === 'published';
    const ok = await confirm({
        title: live ? `Publish changes to “${page.title}”?` : `Publish “${page.title}”?`,
        message: page.requires_review
            ? 'This page was generated with placeholder legal text and is flagged “requires review”. Publishing confirms its content has been reviewed.'
            : live
              ? 'Visitors will see the current draft instead of the previously published version.'
              : `The page becomes available at ${page.path}${props.agency.status === 'published' ? ' on the live website' : ' once the website is published'}.`,
        confirmLabel: live ? 'Publish changes' : 'Publish page',
    });
    if (ok) post('publish', page);
}

async function unpublish(page: PageRow): Promise<void> {
    const ok = await confirm({
        title: `Unpublish “${page.title}”?`,
        message: `Visitors get a “page not found” at ${page.path} and menu links to it are hidden. The content is kept and the page can be published again at any time.`,
        confirmLabel: 'Unpublish',
        tone: 'danger',
    });
    if (ok) post('unpublish', page);
}

async function discard(page: PageRow): Promise<void> {
    const ok = await confirm({
        title: `Discard draft changes to “${page.title}”?`,
        message: 'Every change made since the page was last published is thrown away and its sections return to the published version. This cannot be undone.',
        confirmLabel: 'Discard draft',
        tone: 'danger',
    });
    if (ok) post('discard', page);
}

async function destroy(page: PageRow): Promise<void> {
    const ok = await confirm({
        title: `Delete “${page.title}”?`,
        message: `The page and its ${page.sections_count} ${page.sections_count === 1 ? 'section' : 'sections'} are removed from the website, and menu links to it are deleted.`,
        confirmLabel: 'Delete page',
        tone: 'danger',
    });
    if (ok) router.delete(action('destroy', page), { preserveScroll: true });
}
</script>

<template>
    <AdminLayout :title="`Pages · ${agency.name}`" :breadcrumbs="[{ label: 'All Agency Websites', href: route('admin.agencies.index') }, { label: agency.name, href: route('admin.agencies.show', agency.id) }, { label: 'Pages' }]">
        <AgencyHeader :agency="agency" current="pages" tool="pages" />

        <div class="mb-4 flex flex-wrap items-end justify-between gap-x-6 gap-y-3">
            <div class="min-w-0">
                <h2 class="text-lg font-semibold tracking-tight text-ink">Website pages</h2>
                <p class="mt-1 max-w-2xl text-[13.5px] text-muted">
                    Each page is built from sections. Edits are saved as a draft and only reach visitors when you publish the page.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <Button v-if="hasRoute('admin.agencies.menus.index')" variant="secondary" :href="route('admin.agencies.menus.index', agency.id)">Edit navigation</Button>
                <Button variant="accent" data-new-page @click="createOpen = true"><FilePlus2 class="size-4" /> New page</Button>
            </div>
        </div>

        <div class="card overflow-hidden">
            <Tabs v-model="view" :tabs="viewTabs" class="px-5 pt-3" />

            <div class="flex flex-wrap items-center gap-2 border-b border-line px-5 py-3">
                <SearchInput v-model="table.filters.search" placeholder="Search title or address…" />
                <Select v-model="table.filters.type" :options="types" placeholder="All page types" class="w-44" size="sm" aria-label="Filter by page type" />
                <Button v-if="hasFilters" variant="ghost" size="sm" @click="table.reset()"><Undo2 class="size-3.5" /> Reset</Button>
            </div>

            <DataTable :rows="pages.data" :columns="columns" :sort="table.filters.sort" :direction="table.filters.direction" @sort="table.sortBy">
                <template #cell-title="{ row }">
                    <Link :href="row.builder_url" class="group/link flex items-center gap-3">
                        <span class="inline-grid size-9 shrink-0 place-items-center rounded-lg bg-sunken text-body ring-1 ring-line">
                            <component :is="row.is_home ? House : LayoutTemplate" class="size-4" aria-hidden="true" />
                        </span>
                        <span class="min-w-0">
                            <span class="flex items-center gap-1.5">
                                <span class="truncate font-medium text-ink group-hover/link:underline">{{ row.title }}</span>
                                <Lock v-if="row.is_system" class="size-3 shrink-0 text-faint" aria-label="System page" />
                            </span>
                            <span class="block truncate text-[11.5px] text-muted">{{ row.sections_count }} {{ row.sections_count === 1 ? 'section' : 'sections' }}<template v-if="!row.show_in_sitemap"> · not in sitemap</template></span>
                        </span>
                    </Link>
                </template>
                <template #cell-slug="{ row }">
                    <span class="font-mono text-[12px] text-body">{{ row.path }}</span>
                </template>
                <template #cell-type="{ row }">{{ row.type_label }}</template>
                <template #cell-status="{ row }">
                    <StatusBadge :status="row.status" />
                </template>
                <template #cell-changes="{ row }">
                    <span class="flex flex-wrap items-center gap-1.5">
                        <Badge v-if="row.requires_review" tone="warning"><TriangleAlert class="size-3" aria-hidden="true" /> Requires review</Badge>
                        <Badge v-if="row.status === 'published' && row.has_unpublished_changes" tone="brand" dot>Unpublished changes</Badge>
                        <span v-if="!row.requires_review && !(row.status === 'published' && row.has_unpublished_changes)" class="text-faint">—</span>
                    </span>
                </template>
                <template #cell-edited_at="{ row }">
                    <span :title="row.edited_at ?? undefined">{{ timeAgo(row.edited_at) }}</span>
                </template>

                <template #actions="{ row }">
                    <div class="flex items-center justify-end gap-1">
                        <Button variant="secondary" size="sm" :href="row.builder_url" class="hidden lg:inline-flex">Edit content</Button>
                        <Dropdown>
                            <template #trigger>
                                <Button variant="ghost" size="sm" icon :aria-label="`Actions for ${row.title}`" :data-actions="row.id"><Ellipsis class="size-4" /></Button>
                            </template>
                            <DropdownItem :icon="LayoutTemplate" :href="row.builder_url">Open builder</DropdownItem>
                            <DropdownItem :icon="Eye" :href="row.preview_url" external>Preview draft</DropdownItem>
                            <DropdownItem v-if="row.live_url" :icon="ArrowUpRight" :href="row.live_url" external>View live page</DropdownItem>
                            <DropdownItem :icon="Settings2" @select="openSettings(row)">Page settings</DropdownItem>
                            <DropdownItem separator />
                            <DropdownItem v-if="row.status !== 'published'" :icon="Rocket" @select="publish(row)">Publish</DropdownItem>
                            <DropdownItem v-else-if="row.has_unpublished_changes" :icon="Rocket" @select="publish(row)">Publish changes</DropdownItem>
                            <DropdownItem v-if="row.can_discard" :icon="History" @select="discard(row)">Discard draft changes</DropdownItem>
                            <DropdownItem v-if="row.status === 'published'" :icon="EyeOff" :disabled="row.is_home && agency.status === 'published'" @select="unpublish(row)">
                                Unpublish
                                <template v-if="row.is_home && agency.status === 'published'" #trailing><span class="text-[11px] text-muted">site is live</span></template>
                            </DropdownItem>
                            <DropdownItem :icon="CopyPlus" @select="post('duplicate', row)">Duplicate</DropdownItem>
                            <template v-if="!row.is_system">
                                <DropdownItem separator />
                                <DropdownItem :icon="Trash2" tone="danger" @select="destroy(row)">Delete</DropdownItem>
                            </template>
                        </Dropdown>
                    </div>
                </template>

                <template #empty>
                    <EmptyState :icon="Files" :title="hasFilters ? 'No pages match these filters' : 'This website has no pages yet'"
                                :description="hasFilters ? 'Try a different search or clear the filters.' : 'Create a page and build it from sections.'">
                        <Button v-if="hasFilters" variant="secondary" @click="table.reset()">Clear filters</Button>
                        <Button v-else variant="accent" @click="createOpen = true"><FilePlus2 class="size-4" /> New page</Button>
                    </EmptyState>
                </template>
            </DataTable>

            <div class="border-t border-line"><Pagination :meta="pages" :only="['pages', 'filters']" /></div>
        </div>

        <p class="mt-4 flex items-start gap-2 text-xs leading-relaxed text-muted">
            <Lock class="mt-0.5 size-3.5 shrink-0" aria-hidden="true" />
            Pages with a lock were generated with the website. They keep their address and cannot be deleted — unpublish one to take it offline.
        </p>

        <CreatePageModal v-model:open="createOpen" :agency-id="agency.id" :host="agency.host" :reserved-slugs="reservedSlugs" :taken-slugs="takenSlugs" />
        <PageSettingsDrawer v-model:open="settingsOpen" :page="settingsPage" :agency-id="agency.id" :host="agency.host" :robots-options="robotsOptions" />
    </AdminLayout>
</template>
