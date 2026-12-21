<script setup lang="ts">
/**
 * Editable list of free-text lines (activities, transfers). Unlike TagInput, a line may be a full
 * sentence containing commas. Enter in the last row adds a new one.
 */
import { Plus, X } from '@lucide/vue';
import { nextTick, ref } from 'vue';
import Button from '@/Components/ui/Button.vue';

const model = defineModel<string[]>({ default: () => [] });

const props = withDefaults(defineProps<{ label: string; placeholder?: string; addLabel?: string; max?: number; errors?: Record<string, string>; errorKey?: string }>(), { max: 40 });

const root = ref<HTMLElement | null>(null);

function update(index: number, value: string): void {
    model.value = model.value.map((line, i) => (i === index ? value : line));
}

async function add(): Promise<void> {
    if (model.value.length >= props.max) return;
    model.value = [...model.value, ''];
    await nextTick();
    root.value?.querySelectorAll<HTMLInputElement>('input')[model.value.length - 1]?.focus();
}

function remove(index: number): void {
    model.value = model.value.filter((_, i) => i !== index);
}

function onEnter(index: number): void {
    if (index === model.value.length - 1 && model.value[index].trim() !== '') add();
}

const error = (index: number): string | undefined => (props.errorKey ? props.errors?.[`${props.errorKey}.${index}`] : undefined);
</script>

<template>
    <div ref="root">
        <ul v-if="model.length" class="space-y-2">
            <li v-for="(line, index) in model" :key="index">
                <div class="flex items-center gap-2">
                    <span class="w-5 shrink-0 text-right text-xs tabular-nums text-faint" aria-hidden="true">{{ index + 1 }}</span>
                    <input :value="line" class="control" :placeholder="placeholder" :aria-label="`${label} ${index + 1}`" :aria-invalid="error(index) ? 'true' : undefined" maxlength="1000"
                           @input="update(index, ($event.target as HTMLInputElement).value)" @keydown.enter.prevent="onEnter(index)" />
                    <Button variant="ghost" size="sm" icon :aria-label="`Remove ${label.toLowerCase()} ${index + 1}`" @click="remove(index)"><X class="size-4" /></Button>
                </div>
                <p v-if="error(index)" class="ml-7 mt-1 text-xs font-medium text-danger" role="alert">{{ error(index) }}</p>
            </li>
        </ul>
        <p v-else class="rounded-md border border-dashed border-line-strong px-3 py-3 text-[13px] text-muted">Nothing added yet.</p>
        <Button v-if="model.length < max" variant="secondary" size="sm" class="mt-3" @click="add"><Plus class="size-3.5" /> {{ addLabel ?? `Add ${label.toLowerCase()}` }}</Button>
    </div>
</template>
