<script setup lang="ts">
/**
 * Scaled live preview of a real agency website (dashboard preview routes).
 * The iframe always renders at the device's true width and is scaled to fit, so what you see is
 * the actual responsive layout. Colour tokens are pushed in with postMessage for instant feedback.
 */
import { useElementSize } from '@vueuse/core';
import { LoaderCircle } from '@lucide/vue';
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import type { ThemeTokens } from '@/types';

export type PreviewDevice = 'desktop' | 'tablet' | 'mobile';

const props = withDefaults(
    defineProps<{
        src: string;
        device?: PreviewDevice;
        tokens?: ThemeTokens | null;
        /** Change to force a reload (after content was saved). */
        reloadKey?: number;
        title?: string;
    }>(),
    { device: 'desktop', tokens: null, reloadKey: 0, title: 'Website preview' },
);

const emit = defineEmits<{ navigate: [path: string] }>();

const SIZES: Record<PreviewDevice, { width: number; height: number }> = {
    desktop: { width: 1440, height: 900 },
    tablet: { width: 834, height: 1112 },
    mobile: { width: 390, height: 844 },
};

const stage = ref<HTMLElement>();
const frame = ref<HTMLIFrameElement>();
const loading = ref(true);
const { width: stageWidth, height: stageHeight } = useElementSize(stage);

const size = computed(() => SIZES[props.device]);
const scale = computed(() => {
    if (!stageWidth.value) return 0.5;
    const fitWidth = stageWidth.value / size.value.width;
    // Phones and tablets also have to fit the available height; desktop simply fills the width and scrolls.
    const fitHeight = props.device === 'desktop' ? Infinity : stageHeight.value / size.value.height;
    return Math.min(1, fitWidth, fitHeight);
});
const frameHeight = computed(() => (props.device === 'desktop' ? Math.max(size.value.height, stageHeight.value / scale.value) : size.value.height));

function sendTokens(): void {
    if (props.tokens && frame.value?.contentWindow) {
        frame.value.contentWindow.postMessage({ type: 'taf:tokens', tokens: { ...props.tokens } }, window.location.origin);
    }
}

function onMessage(event: MessageEvent): void {
    if (event.origin !== window.location.origin || event.source !== frame.value?.contentWindow) return;
    if (event.data?.type === 'taf:preview-ready') {
        loading.value = false;
        sendTokens();
        emit('navigate', String(event.data.path ?? ''));
    }
}

function reload(): void {
    if (!frame.value) return;
    loading.value = true;
    // Keep the page the user navigated to inside the preview when it is still within this preview.
    try {
        const current = frame.value.contentWindow?.location.href;
        frame.value.src = current && current.startsWith(new URL(props.src, window.location.origin).origin + new URL(props.src, window.location.origin).pathname) ? current : props.src;
    } catch {
        frame.value.src = props.src;
    }
}

watch(() => props.tokens, sendTokens, { deep: true });
watch(() => props.reloadKey, reload);
watch(() => props.src, () => {
    loading.value = true;
});

onMounted(() => window.addEventListener('message', onMessage));
onBeforeUnmount(() => window.removeEventListener('message', onMessage));

defineExpose({ reload });
</script>

<template>
    <div ref="stage" class="relative size-full overflow-hidden" :class="device !== 'desktop' && 'grid place-items-center'">
        <div class="origin-top-left overflow-hidden bg-white transition-[width,height] duration-300"
             :class="device === 'desktop' ? '' : 'rounded-[28px] shadow-pop ring-[10px] ring-ink'"
             :style="{ width: `${size.width * scale}px`, height: `${frameHeight * scale}px` }">
            <iframe ref="frame" :src="src" :title="title" :width="size.width" :height="frameHeight" class="origin-top-left border-0 bg-white"
                    :style="{ transform: `scale(${scale})`, width: `${size.width}px`, height: `${frameHeight}px` }"
                    @load="loading = false; sendTokens()" />
        </div>
        <Transition leave-active-class="transition duration-300" leave-to-class="opacity-0">
            <div v-if="loading" class="absolute inset-0 grid place-items-center bg-canvas/70 backdrop-blur-[1px]" role="status">
                <span class="inline-flex items-center gap-2 rounded-full bg-surface px-3.5 py-2 text-[13px] font-medium text-ink shadow-pop"><LoaderCircle class="size-4 animate-spin" /> Rendering preview…</span>
            </div>
        </Transition>
    </div>
</template>
