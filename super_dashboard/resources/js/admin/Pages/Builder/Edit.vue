<script setup lang="ts">
/**
 * Page builder (Homepage Builder + every other page): section list · schema-driven form · live draft preview.
 *
 * Everything edited here is the DRAFT. Section endpoints are JSON (no page reload); the preview iframe
 * re-renders after each successful save. Visitors keep seeing the last published version until "Publish".
 */
import { router } from '@inertiajs/vue3';
import { useEventListener, useStorage } from '@vueuse/core';
import {
    ArrowLeft, ArrowUpRight, Check, ChevronsUpDown, CircleAlert, Eye, History, LoaderCircle, Maximize2, Minimize2, Monitor, MousePointerClick,
    RefreshCw, Rocket, Save, ScanSearch, Smartphone, Tablet, TriangleAlert, Undo2,
} from '@lucide/vue';
import { computed, nextTick, onBeforeUnmount, reactive, ref, watch } from 'vue';
import PreviewPane from '@/Components/builder/PreviewPane.vue';
import SchemaForm from '@/Components/builder/SchemaForm.vue';
import SectionList from '@/Components/builder/SectionList.vue';
import SectionPalette from '@/Components/builder/SectionPalette.vue';
import { sectionIcon } from '@/Components/builder/sectionIcons';
import {
    flattenErrors, type BuilderOptions, type BuilderPage, type BuilderSection, type DraftState, type MediaMap, type PreviewDevice, type RecordOption,
    type SectionData, type SectionDef, type SectionResponse,
} from '@/Components/builder/types';
import AgencyHeader, { type AgencySummary } from '@/Components/layout/AgencyHeader.vue';
import Badge from '@/Components/ui/Badge.vue';
import Button from '@/Components/ui/Button.vue';
import Dropdown from '@/Components/ui/Dropdown.vue';
import DropdownItem from '@/Components/ui/DropdownItem.vue';
import Field from '@/Components/ui/Field.vue';
import Input from '@/Components/ui/Input.vue';
import StatusBadge from '@/Components/ui/StatusBadge.vue';
import Switch from '@/Components/ui/Switch.vue';
import { useConfirmAction } from '@/Components/builder/confirm';
import { useToast } from '@/composables/useToast';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { http, HttpError } from '@/lib/http';
import { route } from '@/lib/route';
import type { MediaSummary } from '@/types';

interface PageLink {
    id: number;
    title: string;
    path: string;
    status: string;
    has_unpublished_changes: boolean;
    url: string;
}

const props = defineProps<{
    agency: AgencySummary;
    page: BuilderPage;
    sections: BuilderSection[];
    definitions: SectionDef[];
    media: MediaMap;
    options: { packages: RecordOption[]; destinations: RecordOption[] };
    pages: PageLink[];
    limits: { sections: number };
}>();

const toast = useToast();
const confirm = useConfirmAction();

const clone = <T,>(value: T): T => JSON.parse(JSON.stringify(value)) as T;
const draftFlags = (page: DraftState): DraftState => ({
    status: page.status,
    requires_review: page.requires_review,
    has_unpublished_changes: page.has_unpublished_changes,
    has_snapshot: page.has_snapshot,
    can_discard: page.can_discard,
});

// --- State ---------------------------------------------------------------------------------------

/** Sections as last saved on the server (the draft). */
const sections = ref<BuilderSection[]>(clone(props.sections));
/** Unsaved form edits per section id. Switching sections never loses them. */
const edits = reactive<Record<number, SectionData>>({});
/** Server validation errors per section id, keyed by field path. */
const errors = reactive<Record<number, Record<string, string>>>({});
const media = reactive<MediaMap>({ ...props.media });
const state = reactive<DraftState>(draftFlags(props.page));

const selectedId = ref<number | null>(sections.value[0]?.id ?? null);
const savingId = ref<number | null>(null);
const working = ref(false);
const publishing = ref(false);
const paletteOpen = ref(false);
const previewKey = ref(0);
const preview = ref<InstanceType<typeof PreviewPane>>();

const device = useStorage<PreviewDevice>('taf:builder-device', 'desktop');
const focusMode = useStorage('taf:builder-focus', false);
/** Below the xl breakpoint the three panes become tabs. */
const pane = ref<'sections' | 'edit' | 'preview'>('sections');

const definitions = computed<Record<string, SectionDef>>(() => Object.fromEntries(props.definitions.map((definition) => [definition.type, definition])));
const options = computed<BuilderOptions>(() => ({
    ...props.options,
    links: [...props.pages.map((link) => ({ path: link.path, label: link.title })), { path: '/packages', label: 'All packages' }]
        .filter((link, index, all) => all.findIndex((other) => other.path === link.path) === index),
}));

const selected = computed(() => sections.value.find((section) => section.id === selectedId.value) ?? null);
const definition = computed(() => (selected.value ? (definitions.value[selected.value.type] ?? null) : null));

const isDirty = (section: BuilderSection): boolean => section.id in edits && JSON.stringify(edits[section.id]) !== JSON.stringify(section.data);
const dirtyIds = computed(() => sections.value.filter(isDirty).map((section) => section.id));
const errorIds = computed(() => Object.entries(errors).filter(([, list]) => Object.keys(list).length).map(([id]) => Number(id)));
const selectedDirty = computed(() => (selected.value ? isDirty(selected.value) : false));
const selectedErrors = computed<Record<string, string>>(() => (selected.value ? (errors[selected.value.id] ?? {}) : {}));
const canAdd = computed(() => sections.value.length < props.limits.sections && !working.value);

const formData = computed<SectionData>({
    get: () => (selected.value ? (edits[selected.value.id] ?? selected.value.data) : {}),
    set: (value) => {
        if (selected.value) edits[selected.value.id] = value;
    },
});

const isPublished = computed(() => state.status === 'published');
const canPublish = computed(() => !isPublished.value || state.has_unpublished_changes || dirtyIds.value.length > 0);
const sectionName = (section: BuilderSection): string => section.label || definitions.value[section.type]?.label || section.type;

// The server is the source of truth: after Publish / Discard (Inertia visits) the props change and local state follows.
watch(() => props.sections, (next) => {
    sections.value = clone(next);
    Object.keys(edits).forEach((id) => delete edits[Number(id)]);
    Object.keys(errors).forEach((id) => delete errors[Number(id)]);
    if (!sections.value.some((section) => section.id === selectedId.value)) selectedId.value = sections.value[0]?.id ?? null;
    previewKey.value++;
});
watch(() => props.page, (page) => Object.assign(state, draftFlags(page)));
watch(() => props.media, (next) => Object.assign(media, next));

// --- Label (editor-facing name) -------------------------------------------------------------------

const labelDraft = ref('');
watch(selected, (section) => (labelDraft.value = section?.label ?? ''), { immediate: true });

function commitLabel(): void {
    const section = selected.value;
    if (section && labelDraft.value.trim() !== (section.label ?? '')) patch(section, { label: labelDraft.value.trim() || null });
}

// --- Server calls ---------------------------------------------------------------------------------

function sectionUrl(action: string, sectionId?: number): string {
    return route(`admin.agencies.pages.sections.${action}`, sectionId ? [props.agency.id, props.page.id, sectionId] : [props.agency.id, props.page.id]);
}

/** Merge an endpoint's answer into local state and refresh the preview. */
function apply(response: SectionResponse): void {
    Object.assign(state, response.page);
    Object.assign(media, response.media);

    const byId = new Map(sections.value.map((section) => [section.id, section]));
    if (response.section) byId.set(response.section.id, response.section);

    sections.value = response.order.map((id) => byId.get(id)).filter((section): section is BuilderSection => Boolean(section));
    previewKey.value++;
}

function report(error: unknown, fallback: string): void {
    toast.error(error instanceof HttpError ? (error.status === 419 ? 'Your session expired. Reload the page and sign in again.' : error.first()) : fallback);
}

async function save(id: number): Promise<boolean> {
    const section = sections.value.find((item) => item.id === id);
    if (!section) return true;

    if (!isDirty(section)) {
        delete edits[id];
        return true;
    }

    const payload = clone(edits[id]);
    const sent = JSON.stringify(payload);
    savingId.value = id;

    try {
        const response = await http.put<SectionResponse>(sectionUrl('update', id), { data: payload });

        // Keep anything typed while the request was in flight.
        if (JSON.stringify(edits[id]) === sent) delete edits[id];
        delete errors[id];
        apply(response);

        return true;
    } catch (error) {
        if (error instanceof HttpError && error.status === 422) {
            errors[id] = flattenErrors(error.errors);
            const count = Object.keys(errors[id]).length;
            toast.error(`${sectionName(section)}: ${count === 1 ? '1 field needs' : `${count} fields need`} attention. Nothing was saved.`);
        } else {
            report(error, 'The section could not be saved. Check your connection and try again.');
        }

        return false;
    } finally {
        savingId.value = null;
    }
}

async function saveAll(): Promise<boolean> {
    for (const id of [...dirtyIds.value]) {
        if (!(await save(id))) {
            select(id, false);
            return false;
        }
    }

    return true;
}

function revert(): void {
    if (!selected.value) return;
    delete edits[selected.value.id];
    delete errors[selected.value.id];
}

/** Label / visibility switches: applied optimistically, rolled back if the server refuses. */
async function patch(section: BuilderSection, attributes: Partial<Pick<BuilderSection, 'label' | 'is_visible' | 'hide_on_mobile' | 'hide_on_desktop'>>): Promise<void> {
    const previous = { label: section.label, is_visible: section.is_visible, hide_on_mobile: section.hide_on_mobile, hide_on_desktop: section.hide_on_desktop };
    Object.assign(section, attributes);

    try {
        apply(await http.patch<SectionResponse>(sectionUrl('settings', section.id), attributes));
    } catch (error) {
        Object.assign(section, previous);
        report(error, 'The change could not be saved.');
    }
}

async function reorder(): Promise<void> {
    try {
        apply(await http.put<SectionResponse>(sectionUrl('reorder'), { ids: sections.value.map((section) => section.id) }));
    } catch (error) {
        report(error, 'The new order could not be saved.');
        router.reload({ only: ['sections', 'page', 'media'] });
    }
}

async function add(type: string): Promise<void> {
    if (working.value) return;
    working.value = true;

    try {
        const response = await http.post<SectionResponse>(sectionUrl('store'), { type, after: selectedId.value });
        apply(response);
        paletteOpen.value = false;
        if (response.section) {
            toast.success(`${definitions.value[type]?.label ?? 'Section'} added to the draft.`);
            select(response.section.id);
        }
    } catch (error) {
        report(error, 'The section could not be added.');
    } finally {
        working.value = false;
    }
}

async function duplicate(section: BuilderSection): Promise<void> {
    if (working.value) return;
    // The copy is made from what is saved, so pending edits are saved first.
    if (isDirty(section) && !(await save(section.id))) return;
    working.value = true;

    try {
        const response = await http.post<SectionResponse>(sectionUrl('duplicate', section.id));
        apply(response);
        if (response.section) select(response.section.id);
    } catch (error) {
        report(error, 'The section could not be duplicated.');
    } finally {
        working.value = false;
    }
}

async function remove(section: BuilderSection): Promise<void> {
    const ok = await confirm({
        title: `Delete “${sectionName(section)}”?`,
        message: isPublished.value
            ? 'The section is removed from the draft. Visitors keep seeing it until you publish — and “Discard draft” brings it back.'
            : 'The section and its content are removed from this page.',
        confirmLabel: 'Delete section',
        tone: 'danger',
    });
    if (!ok || working.value) return;
    working.value = true;

    try {
        const index = sections.value.findIndex((item) => item.id === section.id);
        const response = await http.delete<SectionResponse>(sectionUrl('destroy', section.id));
        delete edits[section.id];
        delete errors[section.id];
        apply(response);
        if (selectedId.value === section.id) selectedId.value = (sections.value[index] ?? sections.value[index - 1])?.id ?? null;
    } catch (error) {
        report(error, 'The section could not be deleted.');
    } finally {
        working.value = false;
    }
}

// --- Selection & preview --------------------------------------------------------------------------

async function select(id: number, switchPane = true): Promise<void> {
    selectedId.value = id;
    if (switchPane) pane.value = 'edit';
    await nextTick();
    locate();
}

function locate(announce = false): void {
    const section = selected.value;
    if (!section) return;
    const found = preview.value?.focusSection(section.dom_id) ?? false;
    if (announce && !found) {
        toast.info(section.is_visible ? 'This section has nothing to show yet, so the website leaves it out.' : 'This section is hidden, so it is not in the preview.');
    }
}

// --- Page-level actions ---------------------------------------------------------------------------

async function publish(): Promise<void> {
    if (!(await saveAll())) return;

    const ok = await confirm({
        title: isPublished.value ? 'Publish changes?' : `Publish “${props.page.title}”?`,
        message: state.requires_review
            ? 'This page still carries its “requires review” flag: it was generated with placeholder legal text. Publishing confirms the content has been reviewed and is yours.'
            : isPublished.value
              ? 'Visitors will see the current draft instead of the previously published version.'
              : props.agency.status === 'published'
                ? `The page becomes available at ${props.page.path} on the live website.`
                : 'The page will be part of the website as soon as the website itself is published.',
        confirmLabel: isPublished.value ? 'Publish changes' : 'Publish page',
    });
    if (!ok) return;

    router.post(route('admin.agencies.pages.publish', [props.agency.id, props.page.id]), {}, {
        preserveScroll: true,
        preserveState: true,
        onStart: () => (publishing.value = true),
        onFinish: () => (publishing.value = false),
    });
}

async function discard(): Promise<void> {
    const ok = await confirm({
        title: 'Discard draft changes?',
        message: 'Every change made since this page was last published is thrown away — including unsaved edits — and the sections return to the published version. This cannot be undone.',
        confirmLabel: 'Discard draft',
        tone: 'danger',
    });
    if (!ok) return;

    router.post(route('admin.agencies.pages.discard', [props.agency.id, props.page.id]), {}, {
        preserveScroll: true,
        preserveState: true,
        onStart: () => (working.value = true),
        onFinish: () => (working.value = false),
    });
}

// --- Guards & shortcuts ---------------------------------------------------------------------------

const stopGuard = router.on('before', (event) => {
    if (event.detail.visit.method !== 'get' || !dirtyIds.value.length) return;
    if (!window.confirm('You have edits that are not saved to the draft yet. Leave without saving?')) event.preventDefault();
});
onBeforeUnmount(stopGuard);

useEventListener(window, 'beforeunload', (event: BeforeUnloadEvent) => {
    if (dirtyIds.value.length) event.preventDefault();
});

useEventListener(window, 'keydown', (event: KeyboardEvent) => {
    if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 's') {
        event.preventDefault();
        if (selected.value && !savingId.value) save(selected.value.id);
    }
});

const devices: Array<{ value: PreviewDevice; label: string; icon: typeof Monitor }> = [
    { value: 'desktop', label: 'Desktop', icon: Monitor },
    { value: 'tablet', label: 'Tablet', icon: Tablet },
    { value: 'mobile', label: 'Mobile', icon: Smartphone },
];

const pagesUrl = computed(() => route('admin.agencies.pages.index', props.agency.id));
const title = computed(() => (props.page.is_home ? 'Homepage Builder' : `${props.page.title} · Page builder`));
</script>

<template>
    <AdminLayout :title="title" flush>
        <div class="flex min-h-0 flex-1 flex-col xl:h-[calc(100dvh-4rem)] xl:flex-none">
            <div v-if="!focusMode" class="shrink-0 px-4 pt-6 sm:px-6">
                <AgencyHeader :agency="agency" :current="page.is_home ? 'builder' : 'pages'" :tool="page.is_home ? 'builder' : 'pages'" class="mb-0!" />
            </div>

            <!-- Toolbar: which page, its publication state, and the draft workflow -->
            <div class="flex shrink-0 flex-wrap items-center gap-x-3 gap-y-2 border-b border-line bg-surface px-4 py-2.5 sm:px-6">
                <Button variant="ghost" size="sm" icon :href="pagesUrl" aria-label="Back to all pages" title="All pages"><ArrowLeft class="size-4" /></Button>

                <Dropdown align="start" width="w-72">
                    <template #trigger>
                        <button type="button" class="flex min-w-0 max-w-[16rem] items-center gap-2 rounded-md px-2 py-1 text-left transition hover:bg-ink/5" aria-label="Switch page">
                            <span class="min-w-0">
                                <span class="block truncate text-sm font-semibold leading-tight text-ink">{{ page.title }}</span>
                                <span class="block truncate font-mono text-[11.5px] leading-tight text-muted">{{ page.path }}</span>
                            </span>
                            <ChevronsUpDown class="size-3.5 shrink-0 text-muted" aria-hidden="true" />
                        </button>
                    </template>
                    <p class="px-2.5 pb-1 pt-1.5 text-[11px] font-medium uppercase tracking-wide text-muted">Edit another page</p>
                    <DropdownItem v-for="link in pages" :key="link.id" :href="link.url" :disabled="link.id === page.id">
                        {{ link.title }}
                        <template #trailing>
                            <span v-if="link.id === page.id" class="text-[11px] text-muted">editing</span>
                            <span v-else-if="link.status !== 'published'" class="text-[11px] text-muted">draft</span>
                            <span v-else-if="link.has_unpublished_changes" class="size-1.5 rounded-full bg-brand-500" title="Unpublished changes" />
                        </template>
                    </DropdownItem>
                </Dropdown>

                <div class="flex flex-wrap items-center gap-1.5" aria-live="polite">
                    <StatusBadge :status="state.status" />
                    <Badge v-if="state.requires_review" tone="warning"><TriangleAlert class="size-3" aria-hidden="true" /> Requires review</Badge>
                    <Badge v-if="isPublished && state.has_unpublished_changes" tone="brand" dot data-unpublished-changes>Unpublished changes</Badge>
                    <span v-else-if="isPublished && !dirtyIds.length" class="inline-flex items-center gap-1 text-xs text-muted"><Check class="size-3.5 text-success" aria-hidden="true" /> Live version is up to date</span>
                    <Badge v-if="dirtyIds.length" tone="neutral">{{ dirtyIds.length }} unsaved</Badge>
                </div>

                <div class="ml-auto flex flex-wrap items-center gap-1.5">
                    <Button variant="ghost" size="sm" icon class="hidden xl:inline-flex" :aria-label="focusMode ? 'Show website header' : 'Hide website header for more room'" :title="focusMode ? 'Show website header' : 'More room'" :aria-pressed="focusMode" @click="focusMode = !focusMode">
                        <component :is="focusMode ? Minimize2 : Maximize2" class="size-4" />
                    </Button>
                    <Button v-if="page.live_url" variant="ghost" size="sm" :href="page.live_url" external target="_blank" rel="noopener">Live page <ArrowUpRight class="size-3.5" /></Button>
                    <Button v-if="state.can_discard" variant="ghost" size="sm" :disabled="working || publishing" data-discard @click="discard"><History class="size-4" /> Discard draft</Button>
                    <Button v-if="dirtyIds.length > 1 || (dirtyIds.length === 1 && !selectedDirty)" variant="secondary" size="sm" :loading="savingId !== null" @click="saveAll"><Save class="size-4" /> Save all</Button>
                    <Button variant="accent" size="sm" :disabled="!canPublish || working" :loading="publishing" data-publish @click="publish">
                        <Rocket v-if="!publishing" class="size-4" /> {{ isPublished ? 'Publish changes' : 'Publish page' }}
                    </Button>
                </div>
            </div>

            <!-- Legal placeholders stay flagged until a human has reviewed and published them -->
            <div v-if="state.requires_review" class="flex shrink-0 items-start gap-3 border-b border-warning/25 bg-warning-soft px-4 py-3 sm:px-6" role="status" data-review-notice>
                <TriangleAlert class="mt-0.5 size-4 shrink-0 text-warning" aria-hidden="true" />
                <p class="text-[13px] leading-relaxed text-body">
                    <strong class="font-semibold text-ink">Requires review before publishing.</strong>
                    This page was generated with placeholder text that only lists what the policy should cover. Replace it with the agency’s own reviewed wording — the page stays a draft, and this notice stays, until you publish it.
                </p>
            </div>

            <!-- Pane switcher (stacked layout below xl) -->
            <div class="flex shrink-0 gap-1 border-b border-line bg-canvas px-4 py-2 sm:px-6 xl:hidden" role="tablist" aria-label="Builder panes">
                <button v-for="tab in [{ value: 'sections', label: `Sections (${sections.length})` }, { value: 'edit', label: 'Edit' }, { value: 'preview', label: 'Preview' }] as const" :key="tab.value" type="button" role="tab"
                        :aria-selected="pane === tab.value" class="flex-1 rounded-md px-3 py-1.5 text-[13px] font-medium transition"
                        :class="pane === tab.value ? 'bg-ink text-white' : 'text-body hover:bg-ink/5'" @click="pane = tab.value">
                    {{ tab.label }}
                </button>
            </div>

            <div class="flex min-h-0 flex-1 xl:min-h-[30rem]">
                <!-- 1 · Sections -->
                <aside class="min-w-0 flex-col border-line bg-canvas xl:flex xl:w-[19rem] xl:shrink-0 xl:border-r" :class="pane === 'sections' ? 'flex w-full' : 'hidden'" aria-label="Page sections">
                    <SectionList v-model="sections" :definitions="definitions" :selected-id="selectedId" :dirty-ids="dirtyIds" :error-ids="errorIds" :can-add="canAdd"
                                 @select="select" @reorder="reorder" @visibility="patch($event, { is_visible: !$event.is_visible })" @duplicate="duplicate" @remove="remove" @add="paletteOpen = true" />
                </aside>

                <!-- 2 · Schema-driven form for the selected section -->
                <section class="min-w-0 flex-col border-line bg-surface xl:flex xl:w-[26rem] xl:shrink-0 xl:border-r" :class="pane === 'edit' ? 'flex w-full' : 'hidden'" aria-label="Section editor">
                    <template v-if="selected && definition">
                        <header class="flex shrink-0 items-start gap-3 border-b border-line px-4 py-3">
                            <span class="inline-grid size-9 shrink-0 place-items-center rounded-md bg-ink text-white"><component :is="sectionIcon(definition.icon)" class="size-[18px]" aria-hidden="true" /></span>
                            <div class="min-w-0 flex-1">
                                <h2 class="truncate text-sm font-semibold text-ink">{{ definition.label }}</h2>
                                <p class="text-xs leading-snug text-muted">{{ definition.description }}</p>
                            </div>
                            <Button variant="ghost" size="sm" icon class="hidden xl:inline-flex" aria-label="Show this section in the preview" title="Show in preview" @click="locate(true)"><ScanSearch class="size-4" /></Button>
                        </header>

                        <div class="scroll-slim min-h-0 flex-1 xl:overflow-y-auto">
                            <!-- Section settings: saved the moment they change -->
                            <div class="space-y-3 border-b border-line bg-canvas/50 px-4 py-4">
                                <Field label="Name in the section list" v-slot="f">
                                    <Input v-model="labelDraft" v-bind="f" :placeholder="`${definition.label} — only editors see this name`" maxlength="120" @blur="commitLabel" @keydown.enter.prevent="commitLabel" />
                                </Field>
                                <div class="flex flex-wrap gap-x-5 gap-y-2.5">
                                    <Switch :model-value="selected.is_visible" label="Visible" @update:model-value="patch(selected, { is_visible: $event })" />
                                    <Switch :model-value="selected.hide_on_mobile" label="Hide on mobile" :disabled="!selected.is_visible" @update:model-value="patch(selected, { hide_on_mobile: $event })" />
                                    <Switch :model-value="selected.hide_on_desktop" label="Hide on desktop" :disabled="!selected.is_visible" @update:model-value="patch(selected, { hide_on_desktop: $event })" />
                                </div>
                                <p v-if="selected.is_visible && selected.hide_on_mobile && selected.hide_on_desktop" class="flex items-start gap-1.5 text-xs text-warning">
                                    <CircleAlert class="mt-px size-3.5 shrink-0" aria-hidden="true" /> Hidden on both mobile and desktop — nobody will see this section.
                                </p>
                            </div>

                            <form class="px-4 py-4" novalidate @submit.prevent="save(selected.id)">
                                <div v-if="Object.keys(selectedErrors).length" class="mb-4 flex items-start gap-2 rounded-md border border-danger/25 bg-danger-soft px-3 py-2.5 text-[13px] text-danger" role="alert">
                                    <CircleAlert class="mt-0.5 size-4 shrink-0" aria-hidden="true" />
                                    <span>Some fields could not be saved. They are marked below — fix them and save again.</span>
                                </div>
                                <SchemaForm :key="selected.id" v-model="formData" :fields="definition.fields" :errors="selectedErrors" path="data" :agency-id="agency.id" :media="media" :options="options"
                                            @media="(asset: MediaSummary) => (media[asset.id] = asset)" />
                                <button type="submit" class="sr-only" tabindex="-1">Save section</button>
                            </form>
                        </div>

                        <footer class="sticky bottom-0 flex shrink-0 items-center gap-2 border-t border-line bg-surface/95 px-4 py-3 backdrop-blur">
                            <p class="mr-auto flex min-w-0 items-center gap-1.5 text-xs" :class="selectedDirty ? 'text-ink' : 'text-muted'" aria-live="polite">
                                <template v-if="savingId === selected.id"><LoaderCircle class="size-3.5 animate-spin" aria-hidden="true" /> Saving…</template>
                                <template v-else-if="selectedDirty"><span class="size-1.5 shrink-0 rounded-full bg-brand-500" aria-hidden="true" /> <span class="truncate">Unsaved edits</span></template>
                                <template v-else><Check class="size-3.5 text-success" aria-hidden="true" /> <span class="truncate">Saved to draft</span></template>
                            </p>
                            <Button v-if="selectedDirty" variant="ghost" size="sm" :disabled="savingId !== null" @click="revert"><Undo2 class="size-3.5" /> Revert</Button>
                            <Button variant="primary" size="sm" :disabled="!selectedDirty" :loading="savingId === selected.id" data-save-section @click="save(selected.id)">
                                <Save v-if="savingId !== selected.id" class="size-3.5" /> Save section
                            </Button>
                        </footer>
                    </template>

                    <div v-else class="grid flex-1 place-items-center px-6 py-16 text-center">
                        <div>
                            <span class="mx-auto mb-4 inline-grid size-12 place-items-center rounded-xl border border-line bg-canvas text-muted"><MousePointerClick class="size-5" aria-hidden="true" /></span>
                            <h2 class="text-[15px] font-semibold text-ink">{{ sections.length ? 'Select a section to edit' : 'Start with a section' }}</h2>
                            <p class="mx-auto mt-1 max-w-xs text-[13px] text-muted">{{ sections.length ? 'Pick a section from the list to change its content.' : 'Pages are built from sections — heroes, package grids, text, galleries and more.' }}</p>
                            <Button v-if="!sections.length" class="mt-5" variant="primary" @click="paletteOpen = true">Add the first section</Button>
                        </div>
                    </div>
                </section>

                <!-- 3 · Live preview of the draft -->
                <section class="min-w-0 flex-1 flex-col bg-sunken xl:flex" :class="pane === 'preview' ? 'flex' : 'hidden'" aria-label="Draft preview">
                    <header class="flex shrink-0 flex-wrap items-center gap-2 border-b border-line bg-surface px-4 py-2">
                        <div class="inline-flex rounded-md border border-line-strong bg-canvas p-0.5" role="radiogroup" aria-label="Preview width">
                            <button v-for="option in devices" :key="option.value" type="button" role="radio" :aria-checked="device === option.value" :title="option.label" :data-device="option.value"
                                    class="inline-flex h-7 items-center gap-1.5 rounded px-2 text-xs font-medium transition" :class="device === option.value ? 'bg-ink text-white shadow-card' : 'text-muted hover:text-ink'"
                                    @click="device = option.value">
                                <component :is="option.icon" class="size-3.5" aria-hidden="true" />
                                <span class="hidden 2xl:inline">{{ option.label }}</span><span class="sr-only 2xl:hidden">{{ option.label }}</span>
                            </button>
                        </div>
                        <p class="hidden min-w-0 flex-1 truncate text-xs text-muted sm:block">
                            <Eye class="-mt-px mr-1 inline size-3.5" aria-hidden="true" />
                            <template v-if="dirtyIds.length">Showing the last saved draft — save to update</template>
                            <template v-else>Draft preview · visitors see the published version</template>
                        </p>
                        <div class="ml-auto flex items-center gap-1">
                            <Button variant="ghost" size="sm" icon aria-label="Reload preview" title="Reload preview" @click="preview?.reload()"><RefreshCw class="size-3.5" /></Button>
                            <Button variant="secondary" size="sm" :href="page.preview_url" external target="_blank" rel="noopener" data-open-preview>Open preview <ArrowUpRight class="size-3.5" /></Button>
                        </div>
                    </header>
                    <div class="h-[70dvh] min-h-0 p-3 xl:h-auto xl:flex-1">
                        <div class="size-full overflow-hidden" :class="device === 'desktop' && 'rounded-lg bg-white shadow-card ring-1 ring-line'">
                            <PreviewPane ref="preview" :src="page.preview_url" :device="device" :reload-key="previewKey" :title="`Preview of ${page.title}`" />
                        </div>
                    </div>
                </section>
            </div>
        </div>

        <SectionPalette v-model:open="paletteOpen" :definitions="props.definitions" :busy="working"
                        :disabled-reason="sections.length >= limits.sections ? `This page already has ${limits.sections} sections — the maximum. Remove one to add another.` : null"
                        @select="add" />
    </AdminLayout>
</template>
