<script setup lang="ts">
import { Search, X } from '@lucide/vue';
import { cn } from '@/lib/utils';

const model = defineModel<string | null>();

defineProps<{ placeholder?: string; class?: string }>();
</script>

<template>
    <div :class="cn('relative w-full sm:w-72', $props.class)">
        <Search class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-faint" aria-hidden="true" />
        <input v-model="model" type="search" :placeholder="placeholder ?? 'Search…'" :aria-label="placeholder ?? 'Search'"
               class="control pl-9 pr-8 [&::-webkit-search-cancel-button]:hidden" />
        <button v-if="model" type="button" class="absolute right-2 top-1/2 inline-grid size-5 -translate-y-1/2 place-items-center rounded text-faint hover:text-ink" aria-label="Clear search" @click="model = ''">
            <X class="size-3.5" />
        </button>
    </div>
</template>
