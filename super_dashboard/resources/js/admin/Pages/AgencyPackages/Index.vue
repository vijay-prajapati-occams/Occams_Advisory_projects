<script setup lang="ts">
/**
 * Package assignments of one agency website: which master packages it sells, in what order,
 * which are featured / visible, the homepage collections they belong to, and per-agency overrides.
 */
import { router } from '@inertiajs/vue3';
import { ArrowDown, ArrowUp, ArrowUpRight, EyeOff, GripVertical, ImageOff, Package, Plus, SlidersHorizontal, Star, TriangleAlert, X } from '@lucide/vue';
import { computed, ref, watch } from 'vue';
import AddPackagesModal from '@/Components/catalog/AddPackagesModal.vue';
import CollectionsSelect from '@/Components/catalog/CollectionsSelect.vue';
import OverrideDrawer, { type AssignmentOverrides } from '@/Components/catalog/OverrideDrawer.vue';
import AgencyHeader, { type AgencySummary } from '@/Components/layout/AgencyHeader.vue';
import Badge from '@/Components/ui/Badge.vue';
import Button from '@/Components/ui/Button.vue';
import EmptyState from '@/Components/ui/EmptyState.vue';
import SortableList from '@/Components/ui/SortableList.vue';
import StatusBadge from '@/Components/ui/StatusBadge.vue';
import Switch from '@/Components/ui/Switch.vue';
import { useConfirm } from '@/composables/useConfirm';
import { usePermissions } from '@/composables/usePermissions';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { hasRoute, route } from '@/lib/route';
import type { Option } from '@/types';

interface Assignment extends AssignmentOverrides {
    slug: string;
    destination: string | null;
    category: string | null;
    duration: string;
    status: string;
    is_live: boolean;
    cover: string | null;
    price_formatted: string | null;
    is_sample_price: boolean;
    promo_label: string | null;
    is_visible: boolean;
    is_featured: boolean;
    collections: string[];
}

const props = defineProps<{
    agency: AgencySummary;
    assignments: Assignment[];
    collections: Option<string>[];
    currencies: string[];
    overrideFields: string[];
    destinationNames: string[];
}>();

const { can } = usePermissions();
const confirm = useConfirm();

/* ------------------------------------------------------------------ ordering */

const rows = ref<Assignment[]>([...props.assignments]);
watch(() => props.assignments, (value) => (rows.value = [...value]));

const savingOrder = ref(false);

function saveOrder(): void {
    const ids = rows.value.map((row) => row.id);
    if (ids.join() === props.assignments.map((row) => row.id).join()) return;

    router.put(route('admin.agencies.packages.reorder', props.agency.id), { ids }, {
        preserveScroll: true,
        onStart: () => (savingOrder.value = true),
        onFinish: () => (savingOrder.value = false),
        onError: () => (rows.value = [...props.assignments]),
    });
}

/* ------------------------------------------------------------------ row actions */

function patch(row: Assignment, data: Record<string, unknown>): void {
    router.patch(route('admin.agencies.packages.update', { agency: props.agency.id, agencyPackage: row.id }), data as Record<string, any>, { preserveScroll: true });
}

async function remove(row: Assignment): Promise<void> {
    const ok = await confirm({
        title: `Remove “${row.title}” from this website?`,
        message: `${props.agency.name} will stop selling this package${row.overridden.length ? ` and its ${row.overridden.length} ${row.overridden.length === 1 ? 'override is' : 'overrides are'} discarded` : ''}. The master package itself is not changed and can be added again later.`,
        confirmLabel: 'Remove package',
        tone: 'danger',
    });
    if (ok) router.delete(route('admin.agencies.packages.destroy', { agency: props.agency.id, agencyPackage: row.id }), { preserveScroll: true });
}

/* ------------------------------------------------------------------ dialogs */

const adding = ref(false);
const editingId = ref<number | null>(null);
const overrideOpen = ref(false);
// Always read the edited assignment from fresh props so the drawer reflects the last save.
const editing = computed(() => props.assignments.find((row) => row.id === editingId.value) ?? null);

function customise(row: Assignment): void {
    editingId.value = row.id;
    overrideOpen.value = true;
}

/* ------------------------------------------------------------------ summary */

const summary = computed(() => ({
    total: props.assignments.length,
    live: props.assignments.filter((row) => row.is_live).length,
    featured: props.assignments.filter((row) => row.is_featured).length,
    overridden: props.assignments.filter((row) => row.overridden.length > 0).length,
}));

const packageUrl = (row: Assignment): string | null =>
    props.agency.status === 'published' && props.agency.url && row.is_live ? `${props.agency.url.replace(/\/$/, '')}/packages/${row.slug}` : null;
</script>

<template>
    <AdminLayout :title="`Packages · ${agency.name}`" :breadcrumbs="[{ label: 'All Agency Websites', href: route('admin.agencies.index') }, { label: agency.name, href: route('admin.agencies.show', agency.id) }, { label: 'Packages' }]">
        <AgencyHeader :agency="agency" current="packages" tool="packages" />

        <div class="mb-5 flex flex-wrap items-end justify-between gap-x-6 gap-y-4">
            <div class="min-w-0">
                <h2 class="text-[17px] font-semibold tracking-tight text-ink">Package assignments</h2>
                <p class="mt-1 max-w-2xl text-[13.5px] text-muted">
                    This website sells master packages by reference. Order, featured flags, collections and overrides below belong to {{ agency.name }} only — everything else follows the master catalogue.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <Button v-if="can('catalog.view') && hasRoute('admin.packages.index')" variant="ghost" :href="route('admin.packages.index')">Master catalogue <ArrowUpRight class="size-4" /></Button>
                <Button variant="accent" @click="adding = true"><Plus class="size-4" /> Add packages</Button>
            </div>
        </div>

        <div class="card overflow-hidden">
            <div class="flex flex-wrap items-center gap-x-5 gap-y-2 border-b border-line px-5 py-3 text-[13px]">
                <p><span class="font-semibold tabular-nums text-ink">{{ summary.total }}</span> <span class="text-muted">assigned</span></p>
                <p><span class="font-semibold tabular-nums text-ink">{{ summary.live }}</span> <span class="text-muted">live on the website</span></p>
                <p><span class="font-semibold tabular-nums text-ink">{{ summary.featured }}</span> <span class="text-muted">featured</span></p>
                <p><span class="font-semibold tabular-nums text-ink">{{ summary.overridden }}</span> <span class="text-muted">with overrides</span></p>
                <span v-if="savingOrder" class="ml-auto text-xs text-muted" role="status">Saving order…</span>
                <span v-else-if="rows.length > 1" class="ml-auto hidden text-xs text-muted lg:block">Drag to set the display order — it saves automatically.</span>
            </div>

            <SortableList v-if="rows.length" v-model="rows" item-key="id" class="divide-y divide-line" @change="saveOrder">
                <template #default="{ item: row, index, isFirst, isLast, moveUp, moveDown }">
                    <div class="flex flex-wrap items-center gap-x-3 gap-y-3 px-3 py-3 transition hover:bg-canvas/60 sm:px-4 2xl:flex-nowrap" :class="!row.is_live && 'bg-canvas/50'">
                        <div class="flex min-w-0 flex-1 basis-full items-center gap-3 2xl:basis-0">
                            <button type="button" data-drag-handle class="inline-grid size-8 shrink-0 cursor-grab place-items-center rounded-md text-faint transition hover:bg-ink/5 hover:text-ink active:cursor-grabbing" :aria-label="`Drag to reorder ${row.title}`">
                                <GripVertical class="size-4" />
                            </button>
                            <span class="hidden w-5 shrink-0 text-right text-xs tabular-nums text-faint sm:block">{{ index + 1 }}</span>
                            <span class="relative inline-grid h-12 w-[4.5rem] shrink-0 place-items-center overflow-hidden rounded-md bg-sunken text-faint ring-1 ring-line" :class="!row.is_live && 'opacity-60'">
                                <img v-if="row.cover" :src="row.cover" alt="" loading="lazy" class="size-full object-cover" />
                                <ImageOff v-else class="size-4" aria-hidden="true" />
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="flex flex-wrap items-center gap-x-2 gap-y-1">
                                    <span class="truncate text-sm font-medium text-ink">{{ row.title }}</span>
                                    <Badge v-if="row.promo_label" tone="brand" size="sm">{{ row.promo_label }}</Badge>
                                    <Badge v-if="row.overridden.length" tone="violet" size="sm">{{ row.overridden.length }} {{ row.overridden.length === 1 ? 'override' : 'overrides' }}</Badge>
                                    <StatusBadge v-if="row.status !== 'published'" :status="row.status" size="sm" :label="`Master ${row.status}`" />
                                    <Badge v-if="!row.is_visible" size="sm"><EyeOff class="size-3" aria-hidden="true" /> Hidden</Badge>
                                </p>
                                <p class="mt-0.5 truncate text-xs text-muted">
                                    {{ [row.destination, row.category, row.duration].filter(Boolean).join(' · ') }}
                                    <template v-if="row.overridden.includes('title')"> · master: {{ row.master.title }}</template>
                                </p>
                                <p v-if="row.status !== 'published'" class="mt-0.5 flex items-center gap-1 text-xs text-warning">
                                    <TriangleAlert class="size-3" aria-hidden="true" /> Not shown on the website until the master package is published.
                                </p>
                            </div>
                            <div class="shrink-0 text-right">
                                <p class="text-[13px] font-semibold tabular-nums text-ink">{{ row.price_formatted ?? 'On request' }}</p>
                                <p class="text-[11px] text-muted">{{ row.overridden.includes('price') ? 'agency price' : row.is_sample_price ? 'sample price' : 'master price' }}</p>
                            </div>
                        </div>

                        <div class="flex w-full flex-wrap items-center gap-x-3 gap-y-2 pl-11 sm:pl-[4.25rem] 2xl:w-auto 2xl:flex-nowrap 2xl:pl-0">
                            <CollectionsSelect :model-value="row.collections" :options="collections" :label="row.title" class="max-w-[11rem]" @update:model-value="(value: string[]) => patch(row, { collections: value })" />

                            <button type="button" class="inline-flex h-8 items-center gap-1.5 rounded-md border px-2.5 text-[12.5px] font-medium transition"
                                    :class="row.is_featured ? 'border-brand-300 bg-brand-50 text-brand-700 hover:bg-brand-100' : 'border-line-strong bg-surface text-muted hover:border-faint hover:text-ink'"
                                    :aria-pressed="row.is_featured" :aria-label="`Featured: ${row.title}`" @click="patch(row, { is_featured: !row.is_featured })">
                                <Star class="size-3.5" :class="row.is_featured && 'fill-brand-400 text-brand-500'" aria-hidden="true" /> Featured
                            </button>

                            <Switch :model-value="row.is_visible" :aria-label="`Visible on the website: ${row.title}`" class="!items-center [&>span]:!text-[12.5px] [&>span>span]:!font-normal [&>span>span]:!text-body" @update:model-value="(value: boolean) => patch(row, { is_visible: value })">Visible</Switch>

                            <div class="ml-auto flex items-center 2xl:ml-1">
                                <Button size="sm" variant="secondary" @click="customise(row)"><SlidersHorizontal class="size-3.5" /> Customise</Button>
                                <a v-if="packageUrl(row)" :href="packageUrl(row)!" target="_blank" rel="noopener" class="ml-1 hidden size-8 place-items-center rounded-md text-muted transition hover:bg-ink/5 hover:text-ink sm:inline-grid" :aria-label="`View ${row.title} on the website`" title="View on website"><ArrowUpRight class="size-4" /></a>
                                <button type="button" class="ml-1 inline-grid size-8 place-items-center rounded-md text-muted transition hover:bg-ink/5 hover:text-ink disabled:opacity-30" :disabled="isFirst" :aria-label="`Move ${row.title} up`" @click="moveUp"><ArrowUp class="size-4" /></button>
                                <button type="button" class="inline-grid size-8 place-items-center rounded-md text-muted transition hover:bg-ink/5 hover:text-ink disabled:opacity-30" :disabled="isLast" :aria-label="`Move ${row.title} down`" @click="moveDown"><ArrowDown class="size-4" /></button>
                                <button type="button" class="inline-grid size-8 place-items-center rounded-md text-muted transition hover:bg-danger-soft hover:text-danger" :aria-label="`Remove ${row.title} from this website`" title="Remove from website" @click="remove(row)"><X class="size-4" /></button>
                            </div>
                        </div>
                    </div>
                </template>
            </SortableList>

            <EmptyState v-else :icon="Package" title="No packages assigned yet" :description="`Add published master packages to start selling them on ${agency.name}.`">
                <Button variant="accent" @click="adding = true"><Plus class="size-4" /> Add packages</Button>
            </EmptyState>
        </div>

        <AddPackagesModal v-model:open="adding" :agency-id="agency.id" :agency-name="agency.name" :destination-names="destinationNames" />
        <OverrideDrawer v-model:open="overrideOpen" :agency-id="agency.id" :agency-name="agency.name" :assignment="editing" :currencies="currencies" />
    </AdminLayout>
</template>
