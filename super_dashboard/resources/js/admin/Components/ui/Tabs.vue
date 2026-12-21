<script setup lang="ts">
/** Underlined tab bar. Use with v-model, or pass `href` per tab for route-based tabs. */
import { Link } from '@inertiajs/vue3';
import type { Component } from 'vue';
import { cn } from '@/lib/utils';

export interface TabItem {
    value: string;
    label: string;
    href?: string;
    icon?: Component;
    count?: number | null;
}

const model = defineModel<string>();

defineProps<{ tabs: TabItem[]; class?: string }>();

const base = 'relative inline-flex items-center gap-2 whitespace-nowrap px-1 pb-3 pt-1 text-[13px] font-medium transition';
</script>

<template>
    <div :class="cn('scroll-slim -mb-px flex gap-5 overflow-x-auto border-b border-line', $props.class)" role="tablist">
        <template v-for="tab in tabs" :key="tab.value">
            <component
                :is="tab.href ? Link : 'button'"
                :href="tab.href"
                :type="tab.href ? undefined : 'button'"
                role="tab"
                :aria-selected="model === tab.value"
                :class="cn(base, model === tab.value ? 'text-ink' : 'text-muted hover:text-ink')"
                @click="!tab.href && (model = tab.value)"
            >
                <component :is="tab.icon" v-if="tab.icon" class="size-4" aria-hidden="true" />
                {{ tab.label }}
                <span v-if="tab.count !== undefined && tab.count !== null" class="rounded-full bg-sunken px-1.5 py-px text-[11px] text-muted">{{ tab.count }}</span>
                <span v-if="model === tab.value" class="absolute inset-x-0 -bottom-px h-0.5 rounded-full bg-ink" aria-hidden="true" />
            </component>
        </template>
    </div>
</template>
