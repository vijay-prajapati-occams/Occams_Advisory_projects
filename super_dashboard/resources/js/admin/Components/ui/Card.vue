<script setup lang="ts">
import { cn } from '@/lib/utils';

withDefaults(defineProps<{ title?: string; description?: string; padded?: boolean; class?: string }>(), { padded: true });
</script>

<template>
    <section :class="cn('card', $props.class)">
        <header v-if="title || $slots.header || $slots.actions" class="flex flex-wrap items-start justify-between gap-3 border-b border-line px-5 py-4">
            <slot name="header">
                <div class="min-w-0">
                    <h2 class="text-[15px] font-semibold text-ink">{{ title }}</h2>
                    <p v-if="description" class="mt-0.5 text-[13px] text-muted">{{ description }}</p>
                </div>
            </slot>
            <div v-if="$slots.actions" class="flex shrink-0 items-center gap-2"><slot name="actions" /></div>
        </header>
        <div :class="padded ? 'p-5' : ''"><slot /></div>
        <footer v-if="$slots.footer" class="flex items-center justify-end gap-2 rounded-b-lg border-t border-line bg-canvas/60 px-5 py-3"><slot name="footer" /></footer>
    </section>
</template>
