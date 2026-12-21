<script setup lang="ts">
/**
 * Sortable list of short text lines (inclusions, exclusions).
 * Drag to reorder or use the arrow buttons; Enter adds the next line; pasting several lines adds them all.
 */
import { ArrowDown, ArrowUp, GripVertical, Plus, X } from '@lucide/vue';
import { nextTick, ref, watch } from 'vue';
import Button from '@/Components/ui/Button.vue';
import SortableList from '@/Components/ui/SortableList.vue';
import { uniqueId } from '@/lib/utils';

const model = defineModel<string[]>({ required: true });

const props = withDefaults(
    defineProps<{
        /** Singular noun used in accessible names, e.g. "inclusion". */
        noun: string;
        placeholder?: string;
        addLabel?: string;
        max?: number;
        errors?: Record<string, string | undefined>;
        /** Error key prefix, e.g. "inclusions" → inclusions.0 */
        errorKey?: string;
        disabled?: boolean;
    }>(),
    { max: 60 },
);

interface Row {
    key: string;
    text: string;
}

const rows = ref<Row[]>(model.value.map((text) => ({ key: uniqueId('line'), text })));
const root = ref<HTMLElement>();

// Keep local rows (which carry stable drag keys) in sync with outside changes such as a form reset.
watch(model, (value) => {
    if (value.length !== rows.value.length || value.some((text, index) => text !== rows.value[index].text)) {
        rows.value = value.map((text) => ({ key: uniqueId('line'), text }));
    }
});

function commit(): void {
    model.value = rows.value.map((row) => row.text);
}

async function focusRow(index: number): Promise<void> {
    await nextTick();
    root.value?.querySelectorAll<HTMLInputElement>('input[data-line]')[index]?.focus();
}

function add(after = rows.value.length - 1, text = ''): void {
    if (rows.value.length >= props.max) return;
    rows.value.splice(after + 1, 0, { key: uniqueId('line'), text });
    commit();
    focusRow(after + 1);
}

function remove(index: number): void {
    rows.value.splice(index, 1);
    commit();
    if (rows.value.length) focusRow(Math.max(0, index - 1));
}

function onPaste(event: ClipboardEvent, index: number): void {
    const text = event.clipboardData?.getData('text') ?? '';
    const lines = text.split(/\r?\n/).map((line) => line.replace(/^\s*(?:[-*•·–]|\d+[.)])\s*/, '').trim()).filter(Boolean);
    if (lines.length < 2) return;

    event.preventDefault();
    const room = props.max - rows.value.length + (rows.value[index].text ? 0 : 1);
    const accepted = lines.slice(0, Math.max(0, room));
    if (!accepted.length) return;

    if (!rows.value[index].text) rows.value[index].text = accepted.shift()!;
    rows.value.splice(index + 1, 0, ...accepted.map((line) => ({ key: uniqueId('line'), text: line })));
    commit();
}

function onBackspace(event: KeyboardEvent, index: number): void {
    if (rows.value[index].text === '' && rows.value.length > 0) {
        event.preventDefault();
        remove(index);
    }
}
</script>

<template>
    <div ref="root">
        <SortableList v-if="rows.length" v-model="rows" item-key="key" class="space-y-1.5" @change="commit">
            <template #default="{ item, index, isFirst, isLast, moveUp, moveDown }">
                <div class="group/line flex items-center gap-1.5">
                    <button type="button" data-drag-handle class="inline-grid size-7 shrink-0 cursor-grab place-items-center rounded text-faint transition hover:bg-ink/5 hover:text-ink active:cursor-grabbing"
                            :aria-label="`Drag to reorder ${noun} ${index + 1}`" :disabled="disabled">
                        <GripVertical class="size-4" />
                    </button>
                    <div class="min-w-0 flex-1">
                        <input v-model="item.text" data-line type="text" class="control" :placeholder="placeholder" :maxlength="500" :disabled="disabled"
                               :aria-label="`${noun} ${index + 1}`" :aria-invalid="errors?.[`${errorKey}.${index}`] ? 'true' : undefined"
                               @input="commit" @keydown.enter.prevent="add(index)" @keydown.backspace="onBackspace($event, index)" @paste="onPaste($event, index)" />
                        <p v-if="errors?.[`${errorKey}.${index}`]" class="mt-1 text-xs font-medium text-danger" role="alert">{{ errors[`${errorKey}.${index}`] }}</p>
                    </div>
                    <div class="flex shrink-0 items-center">
                        <button type="button" class="inline-grid size-7 place-items-center rounded text-muted transition hover:bg-ink/5 hover:text-ink disabled:opacity-30" :disabled="isFirst || disabled" :aria-label="`Move ${noun} ${index + 1} up`" @click="moveUp">
                            <ArrowUp class="size-3.5" />
                        </button>
                        <button type="button" class="inline-grid size-7 place-items-center rounded text-muted transition hover:bg-ink/5 hover:text-ink disabled:opacity-30" :disabled="isLast || disabled" :aria-label="`Move ${noun} ${index + 1} down`" @click="moveDown">
                            <ArrowDown class="size-3.5" />
                        </button>
                        <button type="button" class="inline-grid size-7 place-items-center rounded text-muted transition hover:bg-danger-soft hover:text-danger" :disabled="disabled" :aria-label="`Remove ${noun} ${index + 1}`" @click="remove(index)">
                            <X class="size-4" />
                        </button>
                    </div>
                </div>
            </template>
        </SortableList>
        <p v-else class="rounded-md border border-dashed border-line-strong bg-canvas px-3 py-4 text-center text-[13px] text-muted">
            <slot name="empty">Nothing added yet.</slot>
        </p>
        <Button v-if="!disabled" class="mt-2.5" size="sm" variant="secondary" :disabled="rows.length >= max" @click="add()"><Plus class="size-3.5" /> {{ addLabel ?? `Add ${noun}` }}</Button>
    </div>
</template>
