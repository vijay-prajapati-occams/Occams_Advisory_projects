<script setup lang="ts">
/** Donut chart with a legend. Segments are described in the legend text, not by colour alone. */
import { computed } from 'vue';
import { formatNumber } from '@/lib/utils';

const props = withDefaults(
    defineProps<{ segments: Array<{ label: string; value: number; color: string }>; size?: number; centerLabel?: string }>(),
    { size: 148 },
);

const total = computed(() => props.segments.reduce((sum, segment) => sum + segment.value, 0));
const R = 42;
const C = 2 * Math.PI * R;

const arcs = computed(() => {
    let offset = 0;
    return props.segments.filter((segment) => segment.value > 0).map((segment) => {
        const length = total.value ? (segment.value / total.value) * C : 0;
        const arc = { ...segment, dash: `${Math.max(0, length - 1.5)} ${C}`, offset: -offset };
        offset += length;
        return arc;
    });
});
</script>

<template>
    <div class="flex flex-wrap items-center gap-6">
        <svg :width="size" :height="size" viewBox="0 0 100 100" role="img" :aria-label="`${centerLabel ?? 'Total'}: ${formatNumber(total)}`" class="shrink-0 -rotate-90">
            <circle cx="50" cy="50" :r="R" fill="none" stroke="var(--color-sunken)" stroke-width="11" />
            <circle v-for="arc in arcs" :key="arc.label" cx="50" cy="50" :r="R" fill="none" :stroke="arc.color" stroke-width="11" stroke-linecap="butt" :stroke-dasharray="arc.dash" :stroke-dashoffset="arc.offset" />
            <g class="rotate-90" style="transform-origin: 50px 50px">
                <text x="50" y="49" text-anchor="middle" class="fill-ink text-[19px] font-semibold">{{ formatNumber(total) }}</text>
                <text x="50" y="62" text-anchor="middle" class="fill-muted text-[7.5px] uppercase tracking-wider">{{ centerLabel ?? 'Total' }}</text>
            </g>
        </svg>
        <ul class="min-w-0 flex-1 space-y-2 text-[13px]">
            <li v-for="segment in segments" :key="segment.label" class="flex items-center gap-2.5">
                <span class="size-2.5 shrink-0 rounded-[3px]" :style="{ background: segment.color }" aria-hidden="true" />
                <span class="min-w-0 flex-1 truncate text-body">{{ segment.label }}</span>
                <span class="font-medium tabular-nums text-ink">{{ formatNumber(segment.value) }}</span>
                <span class="w-9 text-right text-xs tabular-nums text-muted">{{ total ? Math.round((segment.value / total) * 100) : 0 }}%</span>
            </li>
        </ul>
    </div>
</template>
