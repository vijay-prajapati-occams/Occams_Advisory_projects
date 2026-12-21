<script setup lang="ts">
/** Horizontal ranked bars: "top agencies", "most viewed packages". */
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import { formatNumber } from '@/lib/utils';

const props = defineProps<{
    items: Array<{ label: string; value: number; sublabel?: string | null; href?: string | null }>;
    unit?: string;
    color?: string;
}>();

const max = computed(() => Math.max(1, ...props.items.map((item) => item.value)));
</script>

<template>
    <ol class="space-y-3">
        <li v-for="(item, index) in items" :key="item.label + index">
            <div class="mb-1.5 flex items-baseline justify-between gap-3 text-[13px]">
                <component :is="item.href ? Link : 'span'" :href="item.href ?? undefined" class="min-w-0 truncate font-medium text-ink" :class="item.href && 'hover:underline'">
                    <span class="mr-2 inline-block w-4 text-faint tabular-nums">{{ index + 1 }}</span>{{ item.label }}
                    <span v-if="item.sublabel" class="ml-1.5 font-normal text-muted">{{ item.sublabel }}</span>
                </component>
                <span class="shrink-0 tabular-nums text-body">{{ formatNumber(item.value) }}<span v-if="unit" class="ml-1 text-muted">{{ unit }}</span></span>
            </div>
            <div class="h-1.5 overflow-hidden rounded-full bg-sunken" role="presentation">
                <div class="h-full rounded-full transition-[width] duration-700 ease-out" :style="{ width: `${Math.max(2, (item.value / max) * 100)}%`, background: color ?? 'var(--color-ink)' }" />
            </div>
        </li>
    </ol>
</template>
