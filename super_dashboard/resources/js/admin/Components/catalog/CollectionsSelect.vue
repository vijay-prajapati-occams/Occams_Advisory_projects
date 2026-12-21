<script setup lang="ts">
/**
 * Multi-select of homepage collections for one assigned package ("Popular packages", "Special offers", …).
 * Changes are committed once, when the popover closes.
 */
import { ChevronDown, LayoutGrid } from '@lucide/vue';
import { PopoverContent, PopoverPortal, PopoverRoot, PopoverTrigger } from 'reka-ui';
import { computed, ref, watch } from 'vue';
import Checkbox from '@/Components/ui/Checkbox.vue';
import type { Option } from '@/types';

const props = defineProps<{
    modelValue: string[];
    options: Option<string>[];
    /** Package title, for the accessible name. */
    label: string;
    disabled?: boolean;
}>();

const emit = defineEmits<{ 'update:modelValue': [value: string[]] }>();

const open = ref(false);
const draft = ref<string[]>([...props.modelValue]);

watch(() => props.modelValue, (value) => (draft.value = [...value]));

watch(open, (isOpen) => {
    if (isOpen) {
        draft.value = [...props.modelValue];
        return;
    }
    const next = props.options.map((option) => option.value).filter((value) => draft.value.includes(value));
    if (next.join() !== props.options.map((option) => option.value).filter((value) => props.modelValue.includes(value)).join()) {
        emit('update:modelValue', next);
    }
});

function toggle(value: string, checked: boolean): void {
    draft.value = checked ? [...draft.value, value] : draft.value.filter((item) => item !== value);
}

const summary = computed(() => {
    const selected = props.options.filter((option) => draft.value.includes(option.value));
    if (!selected.length) return 'No collections';
    return selected.length === 1 ? selected[0].label : `${selected.length} collections`;
});
</script>

<template>
    <PopoverRoot v-model:open="open">
        <PopoverTrigger as-child>
            <button type="button" :disabled="disabled" :aria-label="`Homepage collections for ${label}: ${summary}`"
                    class="inline-flex h-8 max-w-full items-center gap-1.5 rounded-md border border-line-strong bg-surface px-2.5 text-[12.5px] transition hover:border-faint disabled:opacity-50"
                    :class="draft.length ? 'text-ink' : 'text-muted'">
                <LayoutGrid class="size-3.5 shrink-0 text-muted" aria-hidden="true" />
                <span class="truncate">{{ summary }}</span>
                <ChevronDown class="size-3.5 shrink-0 text-muted" aria-hidden="true" />
            </button>
        </PopoverTrigger>
        <PopoverPortal>
            <PopoverContent align="start" :side-offset="6" class="z-[70] w-60 rounded-lg bg-surface p-3 shadow-pop outline-none data-[state=open]:animate-pop-in">
                <p class="text-[13px] font-semibold text-ink">Homepage collections</p>
                <p class="mt-0.5 text-xs text-muted">Sections on the homepage can show a collection.</p>
                <div class="mt-3 space-y-2.5">
                    <Checkbox v-for="option in options" :key="option.value" :model-value="draft.includes(option.value)" :label="option.label"
                              @update:model-value="(checked: boolean) => toggle(option.value, checked)" />
                </div>
            </PopoverContent>
        </PopoverPortal>
    </PopoverRoot>
</template>
