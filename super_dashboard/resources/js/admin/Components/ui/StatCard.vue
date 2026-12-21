<script setup lang="ts">
import { TrendingDown, TrendingUp } from '@lucide/vue';
import type { Component } from 'vue';
import { formatNumber } from '@/lib/utils';

defineProps<{
    label: string;
    value: number | string;
    icon?: Component;
    /** Percentage change vs. the previous period. */
    change?: number | null;
    hint?: string;
    href?: string;
}>();
</script>

<template>
    <component :is="href ? 'a' : 'div'" :href="href" class="card group relative block overflow-hidden p-5 transition" :class="href && 'hover:border-line-strong hover:shadow-pop'">
        <div class="flex items-start justify-between gap-3">
            <p class="text-[13px] font-medium text-muted">{{ label }}</p>
            <span v-if="icon" class="inline-grid size-8 place-items-center rounded-lg bg-canvas text-muted ring-1 ring-line transition group-hover:bg-brand-50 group-hover:text-brand-600">
                <component :is="icon" class="size-4" aria-hidden="true" />
            </span>
        </div>
        <p class="mt-3 text-[28px] font-semibold leading-none tracking-tight text-ink tabular-nums">
            {{ typeof value === 'number' ? formatNumber(value) : value }}
        </p>
        <div class="mt-2.5 flex items-center gap-2 text-xs">
            <span v-if="change !== undefined && change !== null" class="inline-flex items-center gap-1 font-medium" :class="change >= 0 ? 'text-success' : 'text-danger'">
                <component :is="change >= 0 ? TrendingUp : TrendingDown" class="size-3.5" aria-hidden="true" />
                {{ change >= 0 ? '+' : '' }}{{ change }}%
            </span>
            <span v-if="hint" class="text-muted">{{ hint }}</span>
        </div>
    </component>
</template>
