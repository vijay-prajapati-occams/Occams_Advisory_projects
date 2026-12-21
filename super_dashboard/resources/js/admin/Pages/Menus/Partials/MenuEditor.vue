<script setup lang="ts">
/**
 * Editor for one navigation menu. Links can be added, edited, removed and reordered (drag or arrows);
 * "Save menu" replaces the whole menu on the server in one step.
 */
import { useForm } from '@inertiajs/vue3';
import { ArrowDown, ArrowUp, EyeOff, FileText, GripVertical, Link2, Package, Plus, Trash2, TriangleAlert, Undo2 } from '@lucide/vue';
import { computed, watch } from 'vue';
import Button from '@/Components/ui/Button.vue';
import Dropdown from '@/Components/ui/Dropdown.vue';
import DropdownItem from '@/Components/ui/DropdownItem.vue';
import Field from '@/Components/ui/Field.vue';
import Input from '@/Components/ui/Input.vue';
import Select from '@/Components/ui/Select.vue';
import SortableList from '@/Components/ui/SortableList.vue';
import Switch from '@/Components/ui/Switch.vue';
import { route } from '@/lib/route';
import { uniqueId } from '@/lib/utils';

export interface MenuItem {
    id: number | null;
    label: string;
    type: 'page' | 'packages' | 'url';
    website_page_id: number | null;
    url: string | null;
    open_in_new_tab: boolean;
    is_visible: boolean;
}

export interface MenuData {
    location: string;
    label: string;
    description: string;
    updated_at: string | null;
    items: MenuItem[];
}

export interface MenuPage {
    id: number;
    title: string;
    path: string;
    type: string;
    status: string;
}

interface Row extends MenuItem {
    key: string;
}

const props = defineProps<{ menu: MenuData; pages: MenuPage[]; agencyId: number; maxItems: number; pagesUrl: string }>();

const emit = defineEmits<{ dirty: [value: boolean] }>();

const toRows = (items: MenuItem[]): Row[] => items.map((item) => ({ ...item, key: uniqueId('link') }));

const form = useForm<{ items: Row[] }>({ items: toRows(props.menu.items) });

// After a save the server's list (with fresh ids) becomes the new baseline.
watch(() => props.menu.items, (items) => {
    form.defaults({ items: toRows(items) });
    form.reset();
    form.clearErrors();
});

watch(() => form.isDirty, (dirty) => emit('dirty', dirty), { immediate: true });

const pageById = computed(() => new Map(props.pages.map((page) => [page.id, page])));
const pageOptions = computed(() => props.pages.map((page) => ({ value: page.id, label: `${page.title}  (${page.path})${page.status === 'published' ? '' : ' — draft'}` })));
const typeOptions = [
    { value: 'page', label: 'Page' },
    { value: 'packages', label: 'Packages listing' },
    { value: 'url', label: 'Custom URL' },
];
const full = computed(() => form.items.length >= props.maxItems);

// Kept out of the template: vue-tsc mis-parses "//" inside static attribute values.
const urlHint = 'A full address (https://…) or a path on this website, such as /packages?destination=dubai';
const urlPlaceholder = 'https://…';

const errorFor = (index: number, field: string): string | undefined => (form.errors as Record<string, string>)[`items.${index}.${field}`];
const listError = computed(() => (form.errors as Record<string, string>).items);

/** Why a link will not be shown on the live website (null = it will). */
function hiddenReason(item: MenuItem): string | null {
    if (!item.is_visible) return 'Switched off';
    if (item.type === 'page') {
        const page = item.website_page_id ? pageById.value.get(item.website_page_id) : null;
        if (!page) return 'No page selected';
        if (page.status !== 'published') return 'Page is not published';
    }
    if (item.type === 'url' && !item.url?.trim()) return 'No address';
    return null;
}

const draftTarget = (item: MenuItem): MenuPage | null => {
    const page = item.type === 'page' && item.website_page_id ? pageById.value.get(item.website_page_id) : null;
    return page && page.status !== 'published' ? page : null;
};

const target = (item: MenuItem): string => {
    if (item.type === 'packages') return '/packages';
    if (item.type === 'url') return item.url?.trim() || '';
    return (item.website_page_id && pageById.value.get(item.website_page_id)?.path) || '';
};

function add(item: Partial<MenuItem>): void {
    if (full.value) return;
    form.items = [...form.items, { id: null, label: '', type: 'page', website_page_id: null, url: null, open_in_new_tab: false, is_visible: true, ...item, key: uniqueId('link') }];
}

function remove(index: number): void {
    form.items = form.items.filter((_, i) => i !== index);
}

function onTypeChange(item: Row): void {
    // Keep only the target that belongs to the chosen type.
    if (item.type !== 'page') item.website_page_id = null;
    if (item.type !== 'url') item.url = null;
    if (item.type === 'packages' && !item.label) item.label = 'Packages';
}

function onPageChange(item: Row): void {
    const page = item.website_page_id ? pageById.value.get(Number(item.website_page_id)) : null;
    if (page && !item.label.trim()) item.label = page.title;
}

function submit(): void {
    form
        .transform((data) => ({
            items: data.items.map((item) => ({
                label: item.label,
                type: item.type,
                website_page_id: item.type === 'page' ? item.website_page_id : null,
                url: item.type === 'url' ? item.url : null,
                open_in_new_tab: item.open_in_new_tab,
                is_visible: item.is_visible,
            })),
        }))
        .put(route('admin.agencies.menus.update', [props.agencyId, props.menu.location]), { preserveScroll: true });
}
</script>

<template>
    <form class="card overflow-hidden" :data-menu="menu.location" @submit.prevent="submit">
        <header class="flex flex-wrap items-start justify-between gap-3 border-b border-line px-5 py-4">
            <div class="min-w-0">
                <h3 class="text-[15px] font-semibold text-ink">{{ menu.label }} menu</h3>
                <p class="mt-0.5 max-w-xl text-[13px] text-muted">{{ menu.description }}</p>
            </div>
            <Dropdown width="w-72">
                <template #trigger>
                    <Button variant="secondary" size="sm" :disabled="full" data-add-link><Plus class="size-4" /> Add link</Button>
                </template>
                <p class="px-2.5 pb-1 pt-1.5 text-[11px] font-medium uppercase tracking-wide text-muted">Link to a page</p>
                <DropdownItem v-for="page in pages" :key="page.id" :icon="FileText" @select="add({ type: 'page', website_page_id: page.id, label: page.title })">
                    {{ page.title }}
                    <template v-if="page.status !== 'published'" #trailing><span class="text-[11px] text-warning">draft</span></template>
                </DropdownItem>
                <DropdownItem separator />
                <DropdownItem :icon="Package" @select="add({ type: 'packages', label: 'Packages' })">Packages listing</DropdownItem>
                <DropdownItem :icon="Link2" @select="add({ type: 'url', url: '', label: '' })">Custom URL…</DropdownItem>
            </Dropdown>
        </header>

        <!-- What visitors will actually get -->
        <div class="border-b border-line bg-canvas/60 px-5 py-3">
            <p class="eyebrow mb-2">On the live website</p>
            <ul v-if="form.items.length" class="flex flex-wrap items-center gap-1.5">
                <li v-for="item in form.items" :key="item.key">
                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset"
                          :class="hiddenReason(item) ? 'bg-transparent text-faint ring-line line-through decoration-faint' : 'bg-surface text-ink ring-line-strong'"
                          :title="hiddenReason(item) ? `Hidden: ${hiddenReason(item)}` : target(item)">
                        <EyeOff v-if="hiddenReason(item)" class="size-3 shrink-0" aria-hidden="true" />
                        {{ item.label.trim() || 'Untitled link' }}
                        <span v-if="hiddenReason(item)" class="sr-only">(hidden: {{ hiddenReason(item) }})</span>
                    </span>
                </li>
            </ul>
            <p v-else class="text-[13px] text-muted">This menu is empty — nothing is shown in this spot.</p>
        </div>

        <div class="p-3 sm:p-4">
            <SortableList v-if="form.items.length" v-model="form.items" item-key="key" class="space-y-2" v-slot="{ item, index, isFirst, isLast, moveUp, moveDown }">
                <div class="rounded-lg border bg-surface p-3 transition" :class="draftTarget(item) ? 'border-warning/40' : 'border-line'" :data-menu-item="index">
                    <div class="flex items-start gap-2">
                        <button type="button" data-drag-handle class="mt-[26px] inline-grid size-8 shrink-0 cursor-grab place-items-center rounded text-faint hover:text-ink active:cursor-grabbing" :aria-label="`Drag to reorder ${item.label || 'link'}`">
                            <GripVertical class="size-4" />
                        </button>

                        <div class="grid min-w-0 flex-1 gap-3 md:grid-cols-[minmax(0,1fr)_11rem_minmax(0,1.3fr)]">
                            <Field label="Label" :error="errorFor(index, 'label')" v-slot="f">
                                <Input v-model="item.label" v-bind="f" maxlength="60" placeholder="About us" />
                            </Field>
                            <Field label="Links to" :error="errorFor(index, 'type')" v-slot="f">
                                <Select v-model="item.type" v-bind="f" :options="typeOptions" @change="onTypeChange(item)" />
                            </Field>
                            <template v-if="item.type === 'page'">
                                <Field label="Page" :error="errorFor(index, 'website_page_id')">
                                    <template #default="f"><Select v-model="item.website_page_id" v-bind="f" :options="pageOptions" placeholder="Choose a page…" @change="onPageChange(item)" /></template>
                                </Field>
                            </template>
                            <template v-else-if="item.type === 'url'">
                                <Field label="Address" :error="errorFor(index, 'url')" :hint="urlHint">
                                    <template #default="f"><Input v-model="item.url" v-bind="f" maxlength="500" :placeholder="urlPlaceholder" inputmode="url" autocapitalize="off" spellcheck="false" /></template>
                                </Field>
                            </template>
                            <template v-else>
                                <Field label="Address">
                                    <div class="rounded-md border border-line bg-sunken px-3 py-2 font-mono text-[13px] text-muted">/packages</div>
                                </Field>
                            </template>
                        </div>

                        <div class="mt-[26px] flex shrink-0 items-center">
                            <button type="button" class="inline-grid size-8 place-items-center rounded text-muted hover:bg-ink/5 hover:text-ink disabled:opacity-30" :disabled="isFirst" :aria-label="`Move ${item.label || 'link'} up`" @click="moveUp"><ArrowUp class="size-4" /></button>
                            <button type="button" class="inline-grid size-8 place-items-center rounded text-muted hover:bg-ink/5 hover:text-ink disabled:opacity-30" :disabled="isLast" :aria-label="`Move ${item.label || 'link'} down`" @click="moveDown"><ArrowDown class="size-4" /></button>
                            <button type="button" class="inline-grid size-8 place-items-center rounded text-muted hover:bg-danger-soft hover:text-danger" :aria-label="`Remove ${item.label || 'link'}`" @click="remove(index)"><Trash2 class="size-4" /></button>
                        </div>
                    </div>

                    <div class="mt-3 flex flex-wrap items-center gap-x-6 gap-y-2 pl-10">
                        <Switch v-model="item.is_visible" label="Show in menu" />
                        <Switch v-model="item.open_in_new_tab" label="Open in a new tab" />
                        <p v-if="draftTarget(item)" class="flex min-w-0 items-start gap-1.5 text-xs text-warning" data-draft-warning>
                            <TriangleAlert class="mt-px size-3.5 shrink-0" aria-hidden="true" />
                            <span>
                                “{{ draftTarget(item)!.title }}” is not published, so the website hides this link.
                                <a :href="pagesUrl" class="font-medium underline underline-offset-2 hover:text-ink">Publish the page</a> to show it.
                            </span>
                        </p>
                    </div>
                </div>
            </SortableList>

            <div v-else class="rounded-lg border border-dashed border-line-strong px-6 py-10 text-center">
                <p class="text-sm font-medium text-ink">No links yet</p>
                <p class="mt-1 text-[13px] text-muted">Use “Add link” to point visitors to a page, the packages listing or any URL.</p>
            </div>

            <p v-if="listError" class="mt-2 text-xs font-medium text-danger" role="alert">{{ listError }}</p>
        </div>

        <footer class="flex flex-wrap items-center gap-2 border-t border-line bg-canvas/60 px-5 py-3">
            <p class="mr-auto text-xs text-muted" aria-live="polite">
                <template v-if="form.isDirty"><span class="mr-1.5 inline-block size-1.5 rounded-full bg-brand-500 align-middle" aria-hidden="true" />Unsaved changes — the website still shows the saved menu.</template>
                <template v-else>{{ form.items.length }} of {{ maxItems }} links · changes go live as soon as you save.</template>
            </p>
            <Button v-if="form.isDirty" variant="ghost" size="sm" :disabled="form.processing" @click="form.reset(); form.clearErrors()"><Undo2 class="size-3.5" /> Reset</Button>
            <Button variant="primary" size="sm" type="submit" :loading="form.processing" :disabled="!form.isDirty" data-save-menu>Save menu</Button>
        </footer>
    </form>
</template>
