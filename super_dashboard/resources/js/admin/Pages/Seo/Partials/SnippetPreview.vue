<script setup lang="ts">
/** Google-style result preview. Long titles and descriptions are cut where a search engine typically cuts them. */
import { computed } from 'vue';

const props = defineProps<{ title: string; description: string; host: string | null; path?: string; siteName: string; favicon?: string | null; noindex?: boolean }>();

const TITLE_LIMIT = 60;
const DESCRIPTION_LIMIT = 160;

const cut = (value: string, limit: number): string => (value.length > limit ? `${value.slice(0, limit).trimEnd()}…` : value);

const shownTitle = computed(() => cut(props.title, TITLE_LIMIT));
const shownDescription = computed(() => cut(props.description, DESCRIPTION_LIMIT));
const crumbs = computed(() => (props.path ?? '/').split('/').filter(Boolean));
</script>

<template>
    <div class="rounded-lg border border-line bg-white p-4" :class="noindex && 'opacity-60'" aria-label="Search result preview">
        <div class="flex items-center gap-2.5">
            <span class="inline-grid size-7 shrink-0 place-items-center overflow-hidden rounded-full bg-[#f1f3f4] text-[11px] font-semibold text-[#5f6368]">
                <img v-if="favicon" :src="favicon" alt="" class="size-[18px] object-contain" />
                <template v-else>{{ siteName.charAt(0) }}</template>
            </span>
            <span class="min-w-0 leading-tight">
                <span class="block truncate text-[13px] text-[#202124]">{{ siteName }}</span>
                <span class="block truncate text-[11.5px] text-[#4d5156]">
                    https://{{ host ?? 'your-domain' }}<template v-for="crumb in crumbs" :key="crumb"> › {{ crumb }}</template>
                </span>
            </span>
        </div>
        <p class="mt-2 text-[18px] leading-snug text-[#1a0dab]" style="font-family: Arial, sans-serif">{{ shownTitle || 'Page title' }}</p>
        <p class="mt-1 text-[13px] leading-[1.55] text-[#4d5156]" style="font-family: Arial, sans-serif">
            {{ shownDescription || 'No description yet — search engines will pick a passage from the page instead.' }}
        </p>
    </div>
</template>
