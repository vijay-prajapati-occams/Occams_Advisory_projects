<script setup lang="ts">
/**
 * Repeater field: an ordered list of rows, each edited with a nested SchemaForm.
 * Rows are collapsed to a title taken from the schema's `item_label` field, can be dragged or moved
 * with the arrow buttons, and the schema's min / max row counts are enforced.
 */
import { ArrowDown, ArrowUp, ChevronDown, GripVertical, Plus, Trash2 } from '@lucide/vue';
import { computed, ref, watch } from 'vue';
import SortableList from '@/Components/ui/SortableList.vue';
import Button from '@/Components/ui/Button.vue';
import { uniqueId } from '@/lib/utils';
import type { MediaSummary } from '@/types';
import SchemaForm from './SchemaForm.vue';
import { defaultsFor, type BuilderOptions, type FieldDef, type MediaMap, type SectionData } from './types';

const model = defineModel<SectionData[]>({ required: true });

const props = defineProps<{
    field: FieldDef;
    errors: Record<string, string>;
    /** Laravel path of the list, e.g. "data.slides". */
    path: string;
    agencyId: number;
    media: MediaMap;
    options: BuilderOptions;
}>();

const emit = defineEmits<{ media: [asset: MediaSummary] }>();

interface Entry {
    key: string;
    row: SectionData;
}

const rowFields = computed(() => props.field.fields ?? []);
const min = computed(() => props.field.min ?? 0);
const max = computed(() => props.field.max ?? 12);

// Rows carry no id, so stable keys for drag & drop live beside them.
const keys = ref<string[]>(model.value.map(() => uniqueId('row')));
const open = ref<Set<string>>(new Set());

watch(() => model.value.length, (count) => {
    if (count !== keys.value.length) keys.value = model.value.map((_, index) => keys.value[index] ?? uniqueId('row'));
});

const entries = computed<Entry[]>({
    get: () => model.value.map((row, index) => ({ key: keys.value[index] ?? `row-${index}`, row })),
    set: (next) => {
        keys.value = next.map((entry) => entry.key);
        model.value = next.map((entry) => entry.row);
    },
});

const singular = computed(() => {
    const label = props.field.label;
    return label.endsWith('s') ? label.slice(0, -1) : label;
});

function title(row: SectionData, index: number): string {
    const value = props.field.item_label ? String(row[props.field.item_label] ?? '').trim() : '';
    return value || `${singular.value} ${index + 1}`;
}

const imageKey = computed(() => rowFields.value.find((sub) => sub.type === 'image')?.key);
const thumb = (row: SectionData): string | null => (imageKey.value && row[imageKey.value] ? (props.media[row[imageKey.value]]?.thumb ?? props.media[row[imageKey.value]]?.url ?? null) : null);

const rowHasError = (index: number): boolean => Object.keys(props.errors).some((key) => key.startsWith(`${props.path}.${index}.`));

// Rows with a validation error open themselves so the message is never hidden.
watch(() => props.errors, () => {
    model.value.forEach((_, index) => {
        if (rowHasError(index) && keys.value[index]) open.value.add(keys.value[index]);
    });
}, { deep: true, immediate: true });

function toggle(key: string): void {
    open.value.has(key) ? open.value.delete(key) : open.value.add(key);
}

function add(): void {
    if (model.value.length >= max.value) return;
    const key = uniqueId('row');
    keys.value = [...keys.value, key];
    open.value.add(key);
    model.value = [...model.value, defaultsFor(rowFields.value)];
}

function remove(index: number): void {
    if (model.value.length <= min.value) return;
    open.value.delete(keys.value[index]);
    keys.value = keys.value.filter((_, i) => i !== index);
    model.value = model.value.filter((_, i) => i !== index);
}

function update(index: number, row: SectionData): void {
    model.value = model.value.map((current, i) => (i === index ? row : current));
}
</script>

<template>
    <fieldset class="min-w-0">
        <legend class="mb-1.5 flex w-full items-center justify-between gap-3">
            <span class="text-[13px] font-medium text-ink">{{ field.label }}</span>
            <span class="text-[11px] tabular-nums text-muted">{{ model.length }} / {{ max }}</span>
        </legend>

        <SortableList v-if="entries.length" v-model="entries" item-key="key" class="space-y-1.5" v-slot="{ item, index, isFirst, isLast, moveUp, moveDown }">
            <div class="overflow-hidden rounded-md border bg-surface transition" :class="rowHasError(index) ? 'border-danger/60' : open.has(item.key) ? 'border-line-strong shadow-card' : 'border-line'">
                <div class="flex items-center gap-1 py-1 pl-1 pr-1.5" :class="open.has(item.key) && 'border-b border-line bg-canvas/60'">
                    <button type="button" data-drag-handle class="inline-grid size-7 shrink-0 cursor-grab place-items-center rounded text-faint hover:text-ink active:cursor-grabbing" :aria-label="`Drag to reorder ${title(item.row, index)}`">
                        <GripVertical class="size-4" />
                    </button>
                    <button type="button" class="flex min-w-0 flex-1 items-center gap-2.5 rounded py-1 pr-1 text-left" :aria-expanded="open.has(item.key)" @click="toggle(item.key)">
                        <img v-if="thumb(item.row)" :src="thumb(item.row)!" alt="" class="size-7 shrink-0 rounded object-cover ring-1 ring-line" />
                        <span class="min-w-0 flex-1 truncate text-[13px] font-medium" :class="rowHasError(index) ? 'text-danger' : 'text-ink'">{{ title(item.row, index) }}</span>
                        <span v-if="rowHasError(index)" class="shrink-0 rounded-full bg-danger-soft px-1.5 py-px text-[10.5px] font-medium text-danger">Needs attention</span>
                        <ChevronDown class="size-4 shrink-0 text-muted transition-transform" :class="open.has(item.key) && 'rotate-180'" aria-hidden="true" />
                    </button>
                    <button type="button" class="inline-grid size-7 place-items-center rounded text-muted hover:bg-ink/5 hover:text-ink disabled:opacity-30" :disabled="isFirst" :aria-label="`Move ${title(item.row, index)} up`" @click="moveUp"><ArrowUp class="size-3.5" /></button>
                    <button type="button" class="inline-grid size-7 place-items-center rounded text-muted hover:bg-ink/5 hover:text-ink disabled:opacity-30" :disabled="isLast" :aria-label="`Move ${title(item.row, index)} down`" @click="moveDown"><ArrowDown class="size-3.5" /></button>
                    <button type="button" class="inline-grid size-7 place-items-center rounded text-muted hover:bg-danger-soft hover:text-danger disabled:opacity-30 disabled:hover:bg-transparent disabled:hover:text-muted"
                            :disabled="model.length <= min" :title="model.length <= min ? `At least ${min} required` : undefined" :aria-label="`Remove ${title(item.row, index)}`" @click="remove(index)">
                        <Trash2 class="size-3.5" />
                    </button>
                </div>
                <div v-if="open.has(item.key)" class="p-3">
                    <SchemaForm :model-value="item.row" :fields="rowFields" :errors="errors" :path="`${path}.${index}`" :agency-id="agencyId" :media="media" :options="options"
                                @update:model-value="update(index, $event)" @media="emit('media', $event)" />
                </div>
            </div>
        </SortableList>
        <p v-else class="rounded-md border border-dashed border-line-strong px-3 py-4 text-center text-[13px] text-muted">Nothing here yet.</p>

        <p v-if="errors[path]" class="mt-1.5 text-xs font-medium text-danger" role="alert">{{ errors[path] }}</p>

        <Button class="mt-2" size="sm" variant="outline" :disabled="model.length >= max" @click="add">
            <Plus class="size-3.5" /> Add {{ singular.toLowerCase() }}
        </Button>
        <span v-if="model.length >= max" class="ml-2 text-[11.5px] text-muted">Maximum of {{ max }} reached</span>
    </fieldset>
</template>
