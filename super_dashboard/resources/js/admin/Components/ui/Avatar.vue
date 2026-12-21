<script setup lang="ts">
import { computed } from 'vue';

const props = withDefaults(defineProps<{ name: string; size?: 'sm' | 'md' | 'lg'; src?: string | null }>(), { size: 'md' });

const initials = computed(() => props.name.split(/\s+/).filter(Boolean).slice(0, 2).map((part) => part[0]?.toUpperCase()).join(''));

// Stable colour per name.
const PALETTE = ['bg-brand-100 text-brand-700', 'bg-info-soft text-info', 'bg-success-soft text-success', 'bg-violet-soft text-violet', 'bg-danger-soft text-danger', 'bg-sunken text-body'];
const tone = computed(() => PALETTE[[...props.name].reduce((sum, char) => sum + char.charCodeAt(0), 0) % PALETTE.length]);
const sizes = { sm: 'size-6 text-[10px]', md: 'size-8 text-xs', lg: 'size-10 text-sm' };
</script>

<template>
    <img v-if="src" :src="src" :alt="name" class="shrink-0 rounded-full object-cover" :class="sizes[size]" />
    <span v-else class="inline-grid shrink-0 place-items-center rounded-full font-semibold" :class="[sizes[size], tone]" :title="name" aria-hidden="true">{{ initials }}</span>
</template>
