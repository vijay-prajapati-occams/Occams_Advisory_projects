<script setup lang="ts">
import type { Component } from 'vue';

defineProps<{ icon?: Component; title: string; description?: string }>();
</script>

<template>
    <div class="flex flex-col items-center justify-center px-6 py-14 text-center">
        <span v-if="icon" class="mb-4 inline-grid size-12 place-items-center rounded-xl border border-line bg-canvas text-muted">
            <component :is="icon" class="size-5" aria-hidden="true" />
        </span>
        <h3 class="text-[15px] font-semibold text-ink">{{ title }}</h3>
        <p v-if="description" class="mt-1 max-w-sm text-[13px] text-muted">{{ description }}</p>
        <div v-if="$slots.default" class="mt-5 flex flex-wrap items-center justify-center gap-2"><slot /></div>
    </div>
</template>
