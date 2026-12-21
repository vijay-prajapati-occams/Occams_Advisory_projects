<script setup lang="ts">
import { SwitchRoot, SwitchThumb } from 'reka-ui';

const model = defineModel<boolean>({ default: false });

defineProps<{ label?: string; description?: string; disabled?: boolean; id?: string }>();
</script>

<template>
    <label class="flex items-start gap-3" :class="disabled && 'cursor-not-allowed opacity-60'">
        <SwitchRoot :id="id" v-model="model" :disabled="disabled"
                    class="relative mt-0.5 inline-flex h-5 w-9 shrink-0 items-center rounded-full bg-line-strong transition data-[state=checked]:bg-success focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-500">
            <SwitchThumb class="block size-4 translate-x-0.5 rounded-full bg-white shadow transition-transform duration-200 data-[state=checked]:translate-x-[18px]" />
        </SwitchRoot>
        <span v-if="label || $slots.default" class="min-w-0">
            <span class="block text-sm font-medium text-ink"><slot>{{ label }}</slot></span>
            <span v-if="description" class="mt-0.5 block text-xs text-muted">{{ description }}</span>
        </span>
    </label>
</template>
