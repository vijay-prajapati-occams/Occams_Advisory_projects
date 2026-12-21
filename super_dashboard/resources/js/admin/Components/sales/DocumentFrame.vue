<script setup lang="ts">
/**
 * Shows the quotation document (the HTML twin of the PDF) in an A4-wide iframe that scales down
 * to fit narrow containers, and grows to the document's own height – no inner scrollbars.
 */
import { useResizeObserver } from '@vueuse/core';
import { LoaderCircle } from '@lucide/vue';
import { computed, ref, watch } from 'vue';

const props = defineProps<{ src: string; title: string }>();

const PAGE_WIDTH = 794; // 595pt at 96dpi

const wrapper = ref<HTMLElement | null>(null);
const frame = ref<HTMLIFrameElement | null>(null);
const available = ref(PAGE_WIDTH);
const contentHeight = ref(1123);
const loading = ref(true);

useResizeObserver(wrapper, ([entry]) => {
    available.value = entry.contentRect.width;
});

const scale = computed(() => Math.min(1, available.value / PAGE_WIDTH));

function onLoad(): void {
    loading.value = false;
    try {
        const document = frame.value?.contentDocument;
        if (document) contentHeight.value = Math.max(document.documentElement.scrollHeight, document.body?.scrollHeight ?? 0, 400);
    } catch {
        // Cross-origin (should not happen): keep the default A4 height.
    }
}

watch(() => props.src, () => (loading.value = true));
</script>

<template>
    <div ref="wrapper" class="relative mx-auto w-full max-w-[794px] overflow-hidden rounded-lg bg-white shadow-card ring-1 ring-line" :style="{ height: `${Math.ceil(contentHeight * scale)}px` }">
        <div v-if="loading" class="absolute inset-0 z-[1] grid place-items-center bg-white text-muted" role="status">
            <span class="inline-flex items-center gap-2 text-[13px]"><LoaderCircle class="size-4 animate-spin" aria-hidden="true" /> Loading document…</span>
        </div>
        <iframe ref="frame" :src="src" :title="title" class="block origin-top-left border-0 bg-white" scrolling="no"
                :style="{ width: `${PAGE_WIDTH}px`, height: `${contentHeight}px`, transform: `scale(${scale})` }"
                @load="onLoad" />
    </div>
</template>
