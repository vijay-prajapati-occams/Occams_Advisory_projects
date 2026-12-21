<script setup lang="ts">
import { cn } from '@/lib/utils';

export type BadgeTone = 'neutral' | 'success' | 'warning' | 'danger' | 'info' | 'brand' | 'violet' | 'dark';

withDefaults(defineProps<{ tone?: BadgeTone; dot?: boolean; size?: 'sm' | 'md' }>(), { tone: 'neutral', size: 'md' });

const tones: Record<BadgeTone, string> = {
    neutral: 'bg-sunken text-body ring-line-strong/60',
    success: 'bg-success-soft text-success ring-success/20',
    warning: 'bg-warning-soft text-warning ring-warning/25',
    danger: 'bg-danger-soft text-danger ring-danger/20',
    info: 'bg-info-soft text-info ring-info/20',
    brand: 'bg-brand-50 text-brand-700 ring-brand-300/60',
    violet: 'bg-violet-soft text-violet ring-violet/20',
    dark: 'bg-ink text-white ring-ink',
};
</script>

<template>
    <span :class="cn('inline-flex items-center gap-1.5 whitespace-nowrap rounded-full font-medium ring-1 ring-inset', size === 'sm' ? 'px-1.5 py-px text-[10.5px]' : 'px-2 py-0.5 text-[11.5px]', tones[tone])">
        <span v-if="dot" class="size-1.5 rounded-full bg-current" aria-hidden="true" />
        <slot />
    </span>
</template>
