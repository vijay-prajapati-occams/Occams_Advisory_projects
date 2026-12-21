<script setup lang="ts">
import { cn } from '@/lib/utils';

defineOptions({ inheritAttrs: false });

const model = defineModel<string | number | null>();

defineProps<{
    type?: string;
    prefix?: string;
    suffix?: string;
    class?: string;
}>();
</script>

<template>
    <div v-if="prefix || suffix || $slots.leading || $slots.trailing" :class="cn('relative flex items-stretch', $props.class)">
        <span v-if="prefix || $slots.leading" class="inline-flex items-center rounded-l-md border border-r-0 border-line-strong bg-sunken px-3 text-[13px] text-muted">
            <slot name="leading">{{ prefix }}</slot>
        </span>
        <input
            v-model="model"
            :type="type ?? 'text'"
            v-bind="$attrs"
            :class="cn('control', (prefix || $slots.leading) && 'rounded-l-none', (suffix || $slots.trailing) && 'rounded-r-none')"
        />
        <span v-if="suffix || $slots.trailing" class="inline-flex items-center rounded-r-md border border-l-0 border-line-strong bg-sunken px-3 text-[13px] text-muted">
            <slot name="trailing">{{ suffix }}</slot>
        </span>
    </div>
    <input v-else v-model="model" :type="type ?? 'text'" v-bind="$attrs" :class="cn('control', $props.class)" />
</template>
