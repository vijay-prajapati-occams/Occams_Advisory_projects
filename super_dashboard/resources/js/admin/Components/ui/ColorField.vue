<script setup lang="ts">
/** Colour swatch + hex text input. Emits only valid #rrggbb values. */
import { ref, watch } from 'vue';

const model = defineModel<string>({ required: true });

defineProps<{ label: string; id?: string }>();

const text = ref(model.value);
watch(model, (value) => (text.value = value));

function commit(): void {
    let value = text.value.trim().toLowerCase();
    if (/^[0-9a-f]{3}$|^[0-9a-f]{6}$/.test(value)) value = `#${value}`;
    if (/^#[0-9a-f]{3}$/.test(value)) value = `#${value[1]}${value[1]}${value[2]}${value[2]}${value[3]}${value[3]}`;

    if (/^#[0-9a-f]{6}$/.test(value)) {
        model.value = value;
        text.value = value;
    } else {
        text.value = model.value; // revert invalid input
    }
}
</script>

<template>
    <div class="flex items-center gap-3 rounded-lg border border-line bg-surface p-2 pr-3 transition focus-within:border-brand-500 focus-within:ring-4 focus-within:ring-brand-500/15">
        <label class="relative size-9 shrink-0 overflow-hidden rounded-md ring-1 ring-inset ring-ink/10" :style="{ backgroundColor: model }">
            <span class="sr-only">{{ label }} colour picker</span>
            <input type="color" :value="model" class="absolute inset-0 size-full cursor-pointer opacity-0" @input="model = ($event.target as HTMLInputElement).value" />
        </label>
        <div class="min-w-0 flex-1">
            <p class="truncate text-[12.5px] font-medium text-ink">{{ label }}</p>
            <input :id="id" v-model="text" :aria-label="`${label} hex value`" spellcheck="false" maxlength="7"
                   class="w-full bg-transparent font-mono text-xs uppercase text-muted outline-none" @change="commit" @keydown.enter.prevent="commit" />
        </div>
    </div>
</template>
