<script setup lang="ts">
import { ChevronDown } from '@lucide/vue';
import { cn } from '@/lib/utils';
import type { Option } from '@/types';

defineOptions({ inheritAttrs: false });

const model = defineModel<string | number | null>();

defineProps<{
    options: Array<Option | string>;
    placeholder?: string;
    class?: string;
    size?: 'sm' | 'md';
}>();

const normalise = (option: Option | string): Option => (typeof option === 'string' ? { value: option, label: option } : option);
</script>

<template>
    <div :class="cn('relative', $props.class)">
        <select v-model="model" v-bind="$attrs" :class="cn('control appearance-none pr-9', size === 'sm' && 'py-1.5 text-[13px]')">
            <option v-if="placeholder !== undefined" :value="null">{{ placeholder }}</option>
            <option v-for="option in options.map(normalise)" :key="String(option.value)" :value="option.value">{{ option.label }}</option>
        </select>
        <ChevronDown class="pointer-events-none absolute right-3 top-1/2 size-4 -translate-y-1/2 text-muted" aria-hidden="true" />
    </div>
</template>
