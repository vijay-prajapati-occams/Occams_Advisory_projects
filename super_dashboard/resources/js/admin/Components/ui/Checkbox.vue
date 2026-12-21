<script setup lang="ts">
import { Check, Minus } from '@lucide/vue';

const model = defineModel<boolean>({ default: false });

defineProps<{ indeterminate?: boolean; label?: string; disabled?: boolean }>();
</script>

<template>
    <label class="inline-flex items-center gap-2.5 text-sm text-ink" :class="disabled && 'cursor-not-allowed opacity-60'">
        <span class="relative inline-grid size-[18px] shrink-0 place-items-center">
            <input v-model="model" type="checkbox" :disabled="disabled" :aria-checked="indeterminate ? 'mixed' : undefined"
                   class="peer size-[18px] appearance-none rounded-[5px] border border-line-strong bg-surface transition checked:border-ink checked:bg-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-500"
                   :class="indeterminate && 'border-ink bg-ink'" />
            <Minus v-if="indeterminate" class="pointer-events-none absolute size-3 text-white" :stroke-width="3" aria-hidden="true" />
            <Check v-else class="pointer-events-none absolute size-3 text-white opacity-0 peer-checked:opacity-100" :stroke-width="3" aria-hidden="true" />
        </span>
        <span v-if="label || $slots.default"><slot>{{ label }}</slot></span>
    </label>
</template>
