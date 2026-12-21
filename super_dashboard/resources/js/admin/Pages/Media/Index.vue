<script setup lang="ts">
/**
 * Media Library: every file the user may see (shared library + their agencies), with search, filters,
 * sorting, multi-file upload, a detail drawer (metadata, crop, replace, usage) and safe deletion.
 */
import { router } from '@inertiajs/vue3';
import { Check, CloudUpload, Film, HardDrive, Images, LayoutGrid, List, Lock, Trash2, Undo2 } from '@lucide/vue';
import { computed, ref } from 'vue';
import MediaDetailDrawer from '@/Components/platform/MediaDetailDrawer.vue';
import MediaUploadPanel from '@/Components/platform/MediaUploadPanel.vue';
import type { MediaRow } from '@/Components/platform/types';
import Badge from '@/Components/ui/Badge.vue';
import Button from '@/Components/ui/Button.vue';
import DataTable, { type Column } from '@/Components/ui/DataTable.vue';
import EmptyState from '@/Components/ui/EmptyState.vue';
import PageHeader from '@/Components/ui/PageHeader.vue';
import Pagination from '@/Components/ui/Pagination.vue';
import SearchInput from '@/Components/ui/SearchInput.vue';
import Select from '@/Components/ui/Select.vue';
import { useConfirm } from '@/composables/useConfirm';
import { useTable } from '@/composables/useTable';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { route } from '@/lib/route';
import { formatBytes, formatDate, formatNumber } from '@/lib/utils';
import type { Option, Paginated, TableFilters } from '@/types';

interface Filters extends TableFilters {
    scope: string | null;
    folder: string | null;
    kind: string | null;
    usage: string | null;
}

const props = defineProps<{
    assets: Paginated<MediaRow>;
    filters: Filters;
    agencies: Option<number>[];
    folders: string[];
    totals: { files: number; bytes: number; shared_files: number; shared_bytes: number; agency_files: number; agency_bytes: number };
    can: { manage_shared: boolean };
    limits: { image_mb: number; video_mb: number; accept: string[] };
}>();

const RELOAD = ['assets', 'filters', 'folders', 'totals'];

const confirm = useConfirm();
const table = useTable<Filters>(route('admin.media.index'), props.filters, { only: RELOAD });

const view = ref<'grid' | 'list'>((() => {
    try {
        return window.localStorage.getItem('taf:media-view') === 'list' ? 'list' : 'grid';
    } catch {
        return 'grid';
    }
})());

function setView(value: 'grid' | 'list'): void {
    view.value = value;
    try {
        window.localStorage.setItem('taf:media-view', value);
    } catch { /* private mode: the choice simply is not remembered */ }
}

const scopeOptions = computed<Option<string>[]>(() => [
    { value: 'shared', label: 'Shared library' },
    ...props.agencies.map((agency) => ({ value: String(agency.value), label: agency.label })),
]);

const SORTS: Array<{ value: string; label: string; sort: string | null; direction: 'asc' | 'desc' | null }> = [
    { value: 'newest', label: 'Newest first', sort: null, direction: null },
    { value: 'oldest', label: 'Oldest first', sort: 'created_at', direction: 'asc' },
    { value: 'name', label: 'Name A–Z', sort: 'name', direction: 'asc' },
    { value: 'largest', label: 'Largest first', sort: 'size', direction: 'desc' },
    { value: 'smallest', label: 'Smallest first', sort: 'size', direction: 'asc' },
];

const sortChoice = computed({
    get: () => SORTS.find((option) => option.sort === (table.filters.sort ?? null) && (option.sort === null || option.direction === table.filters.direction))?.value ?? 'newest',
    set: (value: string) => {
        const option = SORTS.find((entry) => entry.value === value) ?? SORTS[0];
        table.filters.sort = option.sort;
        table.filters.direction = option.direction;
    },
});

const hasFilters = computed(() => Boolean(table.filters.search || table.filters.scope || table.filters.folder || table.filters.kind || table.filters.usage));

const columns: Column[] = [
    { key: 'name', label: 'File', sortable: true },
    { key: 'library', label: 'Library' },
    { key: 'folder', label: 'Folder', sortable: true },
    { key: 'dimensions', label: 'Dimensions' },
    { key: 'size', label: 'Size', sortable: true, align: 'right' },
    { key: 'usage_count', label: 'Usage' },
    { key: 'created_at', label: 'Uploaded', sortable: true },
];

// --- Upload ---------------------------------------------------------------------------------
const uploadOpen = ref(false);
const uploader = ref<InstanceType<typeof MediaUploadPanel>>();
const dragDepth = ref(0);
const canUpload = computed(() => props.can.manage_shared || props.agencies.length > 0);

function openUpload(): void {
    uploadOpen.value = true;
}

function onPageDrop(event: DragEvent): void {
    dragDepth.value = 0;
    const files = event.dataTransfer?.files;
    if (!files?.length || !canUpload.value) return;

    uploadOpen.value = true;
    // The panel mounts on the next tick; hand the files over once it exists.
    window.setTimeout(() => uploader.value?.add(files), 0);
}

function onDragEnter(event: DragEvent): void {
    if (event.dataTransfer?.types.includes('Files')) dragDepth.value++;
}

function reload(): void {
    router.reload({ only: RELOAD });
}

// --- Selection & detail ---------------------------------------------------------------------
const drawerOpen = ref(false);
const activeId = ref<number | null>(null);

function show(asset: MediaRow): void {
    activeId.value = asset.id;
    drawerOpen.value = true;
}

const selected = table.selected;
const isSelected = (id: number): boolean => selected.value.includes(id);

async function bulkDelete(ids: number[]): Promise<void> {
    const ok = await confirm({
        title: `Delete ${ids.length} ${ids.length === 1 ? 'file' : 'files'}?`,
        message: 'Files that are in use are kept and listed afterwards. Everything else is removed permanently, including generated variants.',
        confirmLabel: 'Delete unused files',
        tone: 'danger',
    });
    if (!ok) return;

    router.post(route('admin.media.bulk-destroy'), { ids }, { preserveScroll: true, onSuccess: () => (selected.value = []) });
}

const dimensions = (asset: MediaRow): string => (asset.width && asset.height ? `${asset.width} × ${asset.height}` : asset.is_vector ? 'Vector' : '—');
</script>

<template>
    <AdminLayout title="Media Library" :breadcrumbs="[{ label: 'Media Library' }]">
        <div class="relative" @dragenter.prevent="onDragEnter" @dragover.prevent @dragleave.prevent="dragDepth = Math.max(0, dragDepth - 1)" @drop.prevent="onPageDrop">
            <PageHeader title="Media Library" description="Images and videos for every website. Shared files are available to all agencies; an agency’s own uploads stay private to that agency.">
                <template #actions>
                    <Button v-if="canUpload" variant="primary" @click="openUpload"><CloudUpload class="size-4" /> Upload files</Button>
                </template>
            </PageHeader>

            <!-- Storage totals -->
            <dl class="mb-6 grid gap-px overflow-hidden rounded-lg border border-line bg-line shadow-card sm:grid-cols-3">
                <div class="flex items-center gap-3.5 bg-surface px-5 py-4">
                    <span class="inline-grid size-9 shrink-0 place-items-center rounded-lg bg-canvas text-muted ring-1 ring-line"><HardDrive class="size-4" aria-hidden="true" /></span>
                    <div class="min-w-0">
                        <dt class="text-xs text-muted">Storage used <span class="text-faint">(originals)</span></dt>
                        <dd class="mt-0.5 text-lg font-semibold leading-tight tabular-nums text-ink">{{ formatBytes(totals.bytes) }} <span class="text-[13px] font-normal text-muted">· {{ formatNumber(totals.files) }} {{ totals.files === 1 ? 'file' : 'files' }}</span></dd>
                    </div>
                </div>
                <div class="bg-surface px-5 py-4">
                    <dt class="text-xs text-muted">Shared library</dt>
                    <dd class="mt-0.5 text-lg font-semibold leading-tight tabular-nums text-ink">{{ formatBytes(totals.shared_bytes) }} <span class="text-[13px] font-normal text-muted">· {{ formatNumber(totals.shared_files) }} {{ totals.shared_files === 1 ? 'file' : 'files' }}</span></dd>
                </div>
                <div class="bg-surface px-5 py-4">
                    <dt class="text-xs text-muted">{{ agencies.length === 1 ? agencies[0].label : 'Agency uploads' }}</dt>
                    <dd class="mt-0.5 text-lg font-semibold leading-tight tabular-nums text-ink">{{ formatBytes(totals.agency_bytes) }} <span class="text-[13px] font-normal text-muted">· {{ formatNumber(totals.agency_files) }} {{ totals.agency_files === 1 ? 'file' : 'files' }}</span></dd>
                </div>
            </dl>

            <MediaUploadPanel v-if="uploadOpen" ref="uploader" class="mb-6" :agencies="agencies" :folders="folders" :can-upload-shared="can.manage_shared"
                              :scope="table.filters.scope" :folder="table.filters.folder" :limits="limits" @uploaded="reload" @close="uploadOpen = false" />

            <div class="card overflow-hidden">
                <div class="flex flex-wrap items-center gap-2 border-b border-line px-5 py-3">
                    <SearchInput v-model="table.filters.search" placeholder="Search name, alt text or tag…" class="sm:w-60" />
                    <Select v-model="table.filters.scope" :options="scopeOptions" placeholder="All libraries" class="w-full sm:w-44" size="sm" aria-label="Filter by library" />
                    <Select v-model="table.filters.folder" :options="folders" placeholder="All folders" class="w-[calc(50%-0.25rem)] sm:w-40" size="sm" aria-label="Filter by folder" />
                    <Select v-model="table.filters.kind" :options="[{ value: 'image', label: 'Images' }, { value: 'video', label: 'Videos' }]" placeholder="All types" class="w-[calc(50%-0.25rem)] sm:w-28" size="sm" aria-label="Filter by type" />
                    <Select v-model="table.filters.usage" :options="[{ value: 'used', label: 'In use' }, { value: 'unused', label: 'Unused' }]" placeholder="Any usage" class="w-[calc(50%-0.25rem)] sm:w-28" size="sm" aria-label="Filter by usage" />
                    <Button v-if="hasFilters" variant="ghost" size="sm" @click="table.reset()"><Undo2 class="size-3.5" /> Reset</Button>

                    <div class="ml-auto flex items-center gap-2">
                        <Select v-model="sortChoice" :options="SORTS.map(({ value, label }) => ({ value, label }))" class="w-36" size="sm" aria-label="Sort files" />
                        <div class="inline-flex rounded-md bg-sunken p-0.5" role="group" aria-label="Layout">
                            <button type="button" class="inline-grid size-7 place-items-center rounded-[5px] transition" :class="view === 'grid' ? 'bg-surface text-ink shadow-card' : 'text-muted hover:text-ink'" :aria-pressed="view === 'grid'" aria-label="Grid view" @click="setView('grid')"><LayoutGrid class="size-4" /></button>
                            <button type="button" class="inline-grid size-7 place-items-center rounded-[5px] transition" :class="view === 'list' ? 'bg-surface text-ink shadow-card' : 'text-muted hover:text-ink'" :aria-pressed="view === 'list'" aria-label="List view" @click="setView('list')"><List class="size-4" /></button>
                        </div>
                    </div>
                </div>

                <!-- Grid -->
                <template v-if="view === 'grid'">
                    <div v-if="selected.length" class="sticky top-16 z-10 flex flex-wrap items-center gap-3 border-b border-brand-200 bg-brand-50 px-5 py-2.5 text-[13px]">
                        <span class="font-medium text-brand-700">{{ selected.length }} selected</span>
                        <Button size="xs" variant="danger" @click="bulkDelete(selected)"><Trash2 class="size-3.5" /> Delete</Button>
                        <button type="button" class="ml-auto text-brand-700 underline-offset-2 hover:underline" @click="selected = []">Clear</button>
                    </div>

                    <ul v-if="assets.data.length" class="grid grid-cols-2 gap-4 p-5 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6">
                        <li v-for="asset in assets.data" :key="asset.id" class="group relative">
                            <button type="button" class="block w-full text-left" :aria-label="`Open details of ${asset.name}`" @click="show(asset)">
                                <span class="relative block aspect-square overflow-hidden rounded-lg ring-1 ring-line transition group-hover:ring-2 group-hover:ring-ink" :class="[asset.is_vector ? 'bg-[#cfd2d7]' : 'bg-sunken', isSelected(asset.id) && 'ring-2 !ring-brand-500']">
                                    <img v-if="asset.kind === 'image'" :src="asset.thumb ?? asset.url" :alt="asset.alt_text ?? ''" loading="lazy" class="size-full" :class="asset.is_vector ? 'object-contain p-5' : 'object-cover'" />
                                    <span v-else class="grid size-full place-items-center text-muted"><Film class="size-7" aria-hidden="true" /></span>
                                    <span v-if="asset.usage_count" class="absolute bottom-1.5 left-1.5 rounded-full bg-ink/75 px-1.5 py-px text-[10.5px] font-medium text-white backdrop-blur-sm">In use · {{ asset.usage_count }}</span>
                                    <span v-if="!asset.can_edit" class="absolute bottom-1.5 right-1.5 inline-grid size-5 place-items-center rounded-full bg-ink/75 text-white backdrop-blur-sm" title="Read-only (shared library)"><Lock class="size-3" aria-hidden="true" /></span>
                                </span>
                                <span class="mt-2 block truncate text-[13px] font-medium text-ink">{{ asset.name }}</span>
                                <span class="block truncate text-[11.5px] text-muted">{{ asset.is_shared ? 'Shared' : asset.agency?.name }} · {{ asset.folder }}</span>
                            </button>
                            <label v-if="asset.can_edit" class="absolute left-1.5 top-1.5 inline-grid size-6 cursor-pointer place-items-center rounded-md border bg-surface/95 shadow-card transition focus-within:opacity-100 group-hover:opacity-100"
                                   :class="isSelected(asset.id) ? 'border-brand-500 bg-brand-500 text-white opacity-100' : 'border-line-strong text-transparent opacity-0 max-md:opacity-100'">
                                <input type="checkbox" class="sr-only" :checked="isSelected(asset.id)" :aria-label="`Select ${asset.name}`" @change="table.toggle(asset.id)" />
                                <Check class="size-3.5" :stroke-width="3" aria-hidden="true" />
                            </label>
                        </li>
                    </ul>
                </template>

                <!-- List -->
                <DataTable v-else :rows="assets.data" :columns="columns" :sort="table.filters.sort" :direction="table.filters.direction" selectable v-model:selected="table.selected.value" @sort="table.sortBy">
                    <template #bulk="{ ids }">
                        <Button size="xs" variant="danger" @click="bulkDelete(ids)"><Trash2 class="size-3.5" /> Delete</Button>
                    </template>
                    <template #cell-name="{ row }">
                        <button type="button" class="group/link flex max-w-full items-center gap-3 text-left" @click="show(row)">
                            <span class="inline-grid size-10 shrink-0 place-items-center overflow-hidden rounded-md ring-1 ring-line" :class="row.is_vector ? 'bg-[#cfd2d7]' : 'bg-sunken'">
                                <img v-if="row.kind === 'image'" :src="row.thumb ?? row.url" alt="" loading="lazy" class="size-full" :class="row.is_vector ? 'object-contain p-1.5' : 'object-cover'" />
                                <Film v-else class="size-4 text-muted" aria-hidden="true" />
                            </span>
                            <span class="min-w-0">
                                <span class="block max-w-64 truncate font-medium text-ink group-hover/link:underline">{{ row.name }}</span>
                                <span class="block max-w-64 truncate text-[11.5px] text-muted">{{ row.alt_text ?? 'No alt text' }}</span>
                            </span>
                        </button>
                    </template>
                    <template #cell-library="{ row }">
                        <span class="inline-flex items-center gap-1.5">{{ row.is_shared ? 'Shared' : row.agency?.name }}<Lock v-if="!row.can_edit" class="size-3 text-faint" aria-label="Read-only" /></span>
                    </template>
                    <template #cell-folder="{ row }"><span class="font-mono text-[12px]">{{ row.folder }}</span></template>
                    <template #cell-dimensions="{ row }">{{ dimensions(row) }}</template>
                    <template #cell-size="{ row }">{{ formatBytes(row.size) }}</template>
                    <template #cell-usage_count="{ row }">
                        <Badge :tone="row.usage_count ? 'success' : 'neutral'" size="sm">{{ row.usage_count ? `In use · ${row.usage_count}` : 'Unused' }}</Badge>
                    </template>
                    <template #cell-created_at="{ row }">{{ formatDate(row.created_at) }}</template>
                    <template #actions="{ row }">
                        <Button variant="ghost" size="sm" @click="show(row)">Details</Button>
                    </template>
                </DataTable>

                <EmptyState v-if="!assets.data.length" :icon="Images" :title="hasFilters ? 'No files match these filters' : 'The library is empty'"
                            :description="hasFilters ? 'Try a different search or clear the filters.' : 'Upload images or videos to use them on your websites.'">
                    <Button v-if="hasFilters" variant="secondary" @click="table.reset()">Clear filters</Button>
                    <Button v-else-if="canUpload" variant="primary" @click="openUpload"><CloudUpload class="size-4" /> Upload files</Button>
                </EmptyState>

                <div class="border-t border-line"><Pagination :meta="assets" :only="RELOAD" /></div>
            </div>

            <!-- Page-wide drop target -->
            <div v-if="dragDepth > 0 && canUpload" class="pointer-events-none absolute inset-0 z-20 grid place-items-center rounded-xl border-2 border-dashed border-brand-400 bg-brand-50/90 text-brand-700">
                <p class="flex items-center gap-2 text-sm font-medium"><CloudUpload class="size-5" /> Drop files to upload</p>
            </div>
        </div>

        <MediaDetailDrawer v-model:open="drawerOpen" :asset-id="activeId" :folders="folders" :accept="limits.accept" @changed="reload" @deleted="reload" />
    </AdminLayout>
</template>
