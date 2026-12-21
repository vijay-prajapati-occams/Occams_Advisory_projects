<script setup lang="ts">
/**
 * Lightweight responsive SVG area chart (no chart library).
 * Accessible: exposes a text summary and each point as a focusable, labelled target.
 */
import { useElementSize } from '@vueuse/core';
import { computed, ref } from 'vue';
import { formatNumber } from '@/lib/utils';

const props = withDefaults(
    defineProps<{
        points: Array<{ label: string; value: number }>;
        height?: number;
        color?: string;
        /** Noun for tooltips / the screen-reader summary, e.g. "views". */
        unit?: string;
    }>(),
    { height: 220, color: 'var(--color-brand-500)', unit: '' },
);

const wrapper = ref<HTMLElement>();
const { width } = useElementSize(wrapper);
const hover = ref<number | null>(null);

const PAD = { top: 16, right: 12, bottom: 26, left: 40 };

const max = computed(() => Math.max(1, ...props.points.map((point) => point.value)));
const niceMax = computed(() => {
    // Round up to a "nice" ceiling that divides into four whole-number steps.
    const raw = Math.max(4, max.value);
    const magnitude = 10 ** Math.floor(Math.log10(raw));
    const step = Math.ceil(raw / magnitude / 4) * magnitude;
    return Math.max(4, Math.ceil(raw / (step || 1) / 4) * step * 4 > raw * 4 ? Math.ceil(raw / 4 / (magnitude / 4 || 1)) * (magnitude / 4 || 1) * 4 : step * 4);
});

const coords = computed(() => {
    const innerW = Math.max(1, width.value - PAD.left - PAD.right);
    const innerH = props.height - PAD.top - PAD.bottom;
    const step = props.points.length > 1 ? innerW / (props.points.length - 1) : 0;

    return props.points.map((point, i) => ({
        ...point,
        x: PAD.left + (props.points.length > 1 ? i * step : innerW / 2),
        y: PAD.top + innerH - (point.value / niceMax.value) * innerH,
    }));
});

/** Smooth monotone-ish curve through the points. */
const line = computed(() => {
    const pts = coords.value;
    if (!pts.length) return '';
    return pts.reduce((path, point, i) => {
        if (i === 0) return `M${point.x},${point.y}`;
        const prev = pts[i - 1];
        const cx = (prev.x + point.x) / 2;
        return `${path} C${cx},${prev.y} ${cx},${point.y} ${point.x},${point.y}`;
    }, '');
});

const area = computed(() => {
    const pts = coords.value;
    if (!pts.length) return '';
    const base = props.height - PAD.bottom;
    return `${line.value} L${pts[pts.length - 1].x},${base} L${pts[0].x},${base} Z`;
});

const gridLines = computed(() => [0, 0.25, 0.5, 0.75, 1].map((ratio) => ({
    y: PAD.top + (props.height - PAD.top - PAD.bottom) * (1 - ratio),
    label: formatNumber(Math.round(niceMax.value * ratio)),
})));

const labelEvery = computed(() => Math.max(1, Math.ceil(props.points.length / Math.max(2, Math.floor(width.value / 70)))));
const total = computed(() => props.points.reduce((sum, point) => sum + point.value, 0));
const gradientId = `area-${Math.random().toString(36).slice(2, 8)}`;
</script>

<template>
    <figure ref="wrapper" class="relative w-full" :style="{ height: `${height}px` }">
        <figcaption class="sr-only">
            {{ unit }} over {{ points.length }} periods. Total {{ formatNumber(total) }}, peak {{ formatNumber(max) }}.
        </figcaption>
        <svg v-if="width" :width="width" :height="height" role="img" :aria-label="`${unit} trend chart`" class="overflow-visible">
            <defs>
                <linearGradient :id="gradientId" x1="0" x2="0" y1="0" y2="1">
                    <stop offset="0%" :stop-color="color" stop-opacity="0.22" />
                    <stop offset="100%" :stop-color="color" stop-opacity="0" />
                </linearGradient>
            </defs>
            <g v-for="grid in gridLines" :key="grid.y">
                <line :x1="PAD.left" :x2="width - PAD.right" :y1="grid.y" :y2="grid.y" stroke="var(--color-line)" stroke-dasharray="3 4" />
                <text :x="PAD.left - 8" :y="grid.y + 4" text-anchor="end" class="fill-faint text-[10.5px]">{{ grid.label }}</text>
            </g>
            <path :d="area" :fill="`url(#${gradientId})`" />
            <path :d="line" fill="none" :stroke="color" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            <template v-for="(point, i) in coords" :key="i">
                <text v-if="i % labelEvery === 0" :x="point.x" :y="height - 6" text-anchor="middle" class="fill-faint text-[10.5px]">{{ point.label }}</text>
                <line v-if="hover === i" :x1="point.x" :x2="point.x" :y1="PAD.top" :y2="height - PAD.bottom" stroke="var(--color-line-strong)" />
                <circle v-if="hover === i" :cx="point.x" :cy="point.y" r="4.5" fill="white" :stroke="color" stroke-width="2" />
                <rect :x="point.x - Math.max(6, (width - PAD.left - PAD.right) / points.length / 2)" :y="PAD.top" :width="Math.max(12, (width - PAD.left - PAD.right) / points.length)" :height="height - PAD.top - PAD.bottom"
                      fill="transparent" tabindex="0" role="img" :aria-label="`${point.label}: ${formatNumber(point.value)} ${unit}`" class="outline-none"
                      @mouseenter="hover = i" @mouseleave="hover = null" @focus="hover = i" @blur="hover = null" />
            </template>
        </svg>
        <div v-if="hover !== null && coords[hover]" class="pointer-events-none absolute z-10 -translate-x-1/2 -translate-y-full rounded-md bg-ink px-2.5 py-1.5 text-xs text-white shadow-pop"
             :style="{ left: `${coords[hover].x}px`, top: `${coords[hover].y - 10}px` }">
            <span class="block font-semibold tabular-nums">{{ formatNumber(coords[hover].value) }} {{ unit }}</span>
            <span class="block text-[10.5px] text-white/65">{{ coords[hover].label }}</span>
        </div>
    </figure>
</template>
