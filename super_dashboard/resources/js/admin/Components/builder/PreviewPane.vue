<script setup lang="ts">
/**
 * Live preview of the page DRAFT: an iframe of the dashboard preview route, rendered at the true
 * device width and scaled to fit. It reloads when `reloadKey` changes (after every successful save)
 * and keeps the scroll position, so the editor stays where they were working.
 */
import { useElementSize } from '@vueuse/core';
import { LoaderCircle } from '@lucide/vue';
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import type { PreviewDevice } from './types';

const props = withDefaults(defineProps<{ src: string; device?: PreviewDevice; reloadKey?: number; title?: string }>(), {
    device: 'desktop',
    reloadKey: 0,
    title: 'Page preview',
});

const SIZES: Record<PreviewDevice, { width: number; height: number }> = {
    desktop: { width: 1360, height: 860 },
    tablet: { width: 820, height: 1100 },
    mobile: { width: 390, height: 800 },
};

const stage = ref<HTMLElement>();
const frame = ref<HTMLIFrameElement>();
const loading = ref(true);
const failed = ref(false);
const { width: stageWidth, height: stageHeight } = useElementSize(stage);

let restoreScroll: number | null = null;
let pendingFocus: string | null = null;

const size = computed(() => SIZES[props.device]);
const framed = computed(() => props.device !== 'desktop');
const scale = computed(() => {
    const padding = framed.value ? 40 : 0;
    const width = Math.max(0, stageWidth.value - padding);
    const height = Math.max(0, stageHeight.value - padding);
    if (!width) return 0.5;
    // Desktop fills the pane width and scrolls; phones and tablets must also fit its height.
    return Math.min(1, width / size.value.width, framed.value ? height / size.value.height : Infinity);
});
const frameHeight = computed(() => (framed.value ? size.value.height : Math.max(320, stageHeight.value / scale.value)));

function sameDocument(): boolean {
    try {
        return frame.value?.contentWindow?.location.pathname === new URL(props.src, window.location.origin).pathname;
    } catch {
        return false;
    }
}

function reload(): void {
    if (!frame.value) return;
    loading.value = true;
    failed.value = false;

    try {
        restoreScroll = sameDocument() ? (frame.value.contentWindow?.scrollY ?? null) : null;
        frame.value.contentWindow?.location.replace(props.src);
    } catch {
        frame.value.src = props.src;
    }
}

function onLoad(): void {
    loading.value = false;

    try {
        const view = frame.value?.contentWindow;
        if (!view) return;

        if (pendingFocus) {
            const target = pendingFocus;
            pendingFocus = null;
            focusSection(target, false);
        } else if (restoreScroll !== null) {
            view.scrollTo({ top: restoreScroll, behavior: 'instant' as ScrollBehavior });
        }
    } catch {
        failed.value = true;
    } finally {
        restoreScroll = null;
    }
}

/**
 * Scroll the preview to a rendered section and flash an outline around it.
 * Sections the site leaves out (hidden, or nothing to show yet) simply are not in the document.
 */
function focusSection(domId: string, smooth = true): boolean {
    try {
        if (loading.value) {
            pendingFocus = domId;
            return true;
        }

        const element = frame.value?.contentDocument?.getElementById(domId);
        if (!element) return false;

        element.scrollIntoView({ behavior: smooth ? 'smooth' : ('instant' as ScrollBehavior), block: 'start' });

        const previous = { outline: element.style.outline, offset: element.style.outlineOffset, transition: element.style.transition };
        element.style.transition = 'outline-color 0.4s ease';
        element.style.outline = '3px solid #e58f0d';
        element.style.outlineOffset = '-3px';
        window.setTimeout(() => {
            element.style.outline = previous.outline;
            element.style.outlineOffset = previous.offset;
            element.style.transition = previous.transition;
        }, 1400);

        return true;
    } catch {
        return false;
    }
}

/** The site's preview bridge announces itself as soon as its scripts ran – earlier than the load event. */
function onMessage(event: MessageEvent): void {
    if (event.origin === window.location.origin && event.source === frame.value?.contentWindow && event.data?.type === 'taf:preview-ready') {
        loading.value = false;
    }
}

watch(() => props.reloadKey, reload);
watch(() => props.src, () => {
    loading.value = true;
    restoreScroll = null;
});

onMounted(() => window.addEventListener('message', onMessage));
onBeforeUnmount(() => window.removeEventListener('message', onMessage));

defineExpose({ reload, focusSection });
</script>

<template>
    <div ref="stage" class="relative size-full overflow-hidden" :class="framed && 'grid place-items-center'">
        <div class="origin-top-left overflow-hidden bg-white transition-[width,height] duration-300 ease-out"
             :class="framed ? 'rounded-[26px] shadow-pop ring-[9px] ring-ink' : ''"
             :style="{ width: `${size.width * scale}px`, height: `${frameHeight * scale}px` }">
            <iframe ref="frame" :src="src" :title="title" class="origin-top-left border-0 bg-white"
                    :style="{ transform: `scale(${scale})`, width: `${size.width}px`, height: `${frameHeight}px` }"
                    @load="onLoad" />
        </div>

        <Transition leave-active-class="transition duration-300" leave-to-class="opacity-0">
            <div v-if="loading" class="pointer-events-none absolute inset-x-0 top-3 flex justify-center" role="status">
                <span class="inline-flex items-center gap-2 rounded-full bg-surface px-3 py-1.5 text-xs font-medium text-ink shadow-pop"><LoaderCircle class="size-3.5 animate-spin" /> Updating preview…</span>
            </div>
        </Transition>
    </div>
</template>
