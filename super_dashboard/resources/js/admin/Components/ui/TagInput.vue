<script setup lang="ts">
/** Editable list of short strings (highlights, activities, e-mail recipients…). Enter or comma adds an item. */
import { X } from '@lucide/vue';
import { ref } from 'vue';

const model = defineModel<string[]>({ default: () => [] });

const props = defineProps<{ placeholder?: string; max?: number; id?: string }>();

const draft = ref('');

function add(): void {
    const value = draft.value.trim().replace(/,$/, '');
    if (value && !model.value.includes(value) && (!props.max || model.value.length < props.max)) {
        model.value = [...model.value, value];
    }
    draft.value = '';
}

function remove(index: number): void {
    model.value = model.value.filter((_, i) => i !== index);
}

function onBackspace(): void {
    if (!draft.value && model.value.length) remove(model.value.length - 1);
}
</script>

<template>
    <div class="control flex min-h-[38px] flex-wrap items-center gap-1.5 py-1.5 focus-within:border-brand-500 focus-within:ring-4 focus-within:ring-brand-500/15">
        <span v-for="(item, index) in model" :key="item" class="inline-flex max-w-full items-center gap-1 rounded-md bg-sunken py-0.5 pl-2 pr-1 text-[12.5px] text-ink">
            <span class="truncate">{{ item }}</span>
            <button type="button" class="inline-grid size-4 place-items-center rounded text-muted hover:bg-ink/10 hover:text-ink" :aria-label="`Remove ${item}`" @click="remove(index)">
                <X class="size-3" />
            </button>
        </span>
        <input :id="id" v-model="draft" :placeholder="model.length ? '' : (placeholder ?? 'Type and press Enter')"
               class="min-w-[8rem] flex-1 bg-transparent py-0.5 text-sm outline-none placeholder:text-faint"
               @keydown.enter.prevent="add" @keydown.,.prevent="add" @keydown.backspace="onBackspace" @blur="add" />
    </div>
</template>
