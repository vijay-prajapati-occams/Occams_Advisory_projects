<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ChevronLeft, ChevronRight } from '@lucide/vue';
import { computed } from 'vue';
import type { Paginated } from '@/types';

const props = defineProps<{ meta: Paginated<unknown>; only?: string[] }>();

/** Numbered links only (Laravel adds "Previous"/"Next" as first and last entries). */
const pages = computed(() => props.meta.links.slice(1, -1));
</script>

<template>
    <nav v-if="meta.total > 0" class="flex flex-wrap items-center justify-between gap-3 px-5 py-3 text-[13px] text-muted" aria-label="Pagination">
        <p>
            Showing <span class="font-medium text-ink">{{ meta.from }}</span>–<span class="font-medium text-ink">{{ meta.to }}</span>
            of <span class="font-medium text-ink">{{ meta.total }}</span>
        </p>
        <div v-if="meta.last_page > 1" class="flex items-center gap-1">
            <component :is="meta.prev_page_url ? Link : 'span'" :href="meta.prev_page_url ?? undefined" :only="only" preserve-scroll preserve-state
                       class="inline-grid size-8 place-items-center rounded-md border border-line-strong bg-surface" :class="meta.prev_page_url ? 'text-ink hover:bg-canvas' : 'opacity-40'" aria-label="Previous page">
                <ChevronLeft class="size-4" />
            </component>
            <template v-for="(link, index) in pages" :key="index">
                <span v-if="!link.url" class="px-1.5">…</span>
                <Link v-else :href="link.url" :only="only" preserve-scroll preserve-state
                      class="inline-grid h-8 min-w-8 place-items-center rounded-md px-2 font-medium transition"
                      :class="link.active ? 'bg-ink text-white' : 'text-body hover:bg-ink/5'" :aria-current="link.active ? 'page' : undefined">
                    {{ link.label }}
                </Link>
            </template>
            <component :is="meta.next_page_url ? Link : 'span'" :href="meta.next_page_url ?? undefined" :only="only" preserve-scroll preserve-state
                       class="inline-grid size-8 place-items-center rounded-md border border-line-strong bg-surface" :class="meta.next_page_url ? 'text-ink hover:bg-canvas' : 'opacity-40'" aria-label="Next page">
                <ChevronRight class="size-4" />
            </component>
        </div>
    </nav>
</template>
