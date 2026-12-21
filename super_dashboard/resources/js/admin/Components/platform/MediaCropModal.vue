<script setup lang="ts">
/**
 * Crop a raster image. The selection is sent as pixel coordinates on the stored original
 * (Cropper's getData(true)), so the server crops exactly what is outlined here.
 */
import Cropper from 'cropperjs';
import 'cropperjs/dist/cropper.css';
import { TriangleAlert } from '@lucide/vue';
import { nextTick, onBeforeUnmount, ref, watch } from 'vue';
import Button from '@/Components/ui/Button.vue';
import Modal from '@/Components/ui/Modal.vue';
import { useToast } from '@/composables/useToast';
import { http, HttpError } from '@/lib/http';
import { route } from '@/lib/route';
import type { MediaDetail } from './types';

const open = defineModel<boolean>('open', { default: false });

const props = defineProps<{ asset: MediaDetail | null }>();
const emit = defineEmits<{ cropped: [asset: MediaDetail] }>();

const toast = useToast();
const image = ref<HTMLImageElement>();
const selection = ref({ width: 0, height: 0 });
const ratio = ref<string>('free');
const saving = ref(false);
const ready = ref(false);

let cropper: Cropper | null = null;

const RATIOS: Array<{ value: string; label: string; ratio: number }> = [
    { value: 'free', label: 'Free', ratio: NaN },
    { value: '16:9', label: '16:9', ratio: 16 / 9 },
    { value: '3:2', label: '3:2', ratio: 3 / 2 },
    { value: '4:3', label: '4:3', ratio: 4 / 3 },
    { value: '1:1', label: 'Square', ratio: 1 },
    { value: '4:5', label: '4:5', ratio: 4 / 5 },
];

function destroy(): void {
    cropper?.destroy();
    cropper = null;
    ready.value = false;
}

function setup(): void {
    destroy();
    if (!image.value) return;

    cropper = new Cropper(image.value, {
        viewMode: 1,
        autoCropArea: 1,
        background: false,
        zoomable: false,
        rotatable: false,
        scalable: false,
        movable: false,
        responsive: true,
        checkOrientation: false,
        ready: () => (ready.value = true),
        crop: (event) => (selection.value = { width: Math.round(event.detail.width), height: Math.round(event.detail.height) }),
    });
}

watch(open, async (isOpen) => {
    if (!isOpen) return destroy();
    ratio.value = 'free';
    await nextTick();
    // The dialog content is mounted on open; wait for the <img> to exist and load.
    window.setTimeout(() => (image.value?.complete ? setup() : image.value?.addEventListener('load', setup, { once: true })), 60);
});

watch(ratio, (value) => cropper?.setAspectRatio(RATIOS.find((option) => option.value === value)?.ratio ?? NaN));

onBeforeUnmount(destroy);

async function apply(): Promise<void> {
    if (!cropper || !props.asset) return;

    const data = cropper.getData(true);
    saving.value = true;

    try {
        const response = await http.post<{ data: MediaDetail; message: string }>(route('admin.media.crop', props.asset.id), {
            x: Math.max(0, data.x), y: Math.max(0, data.y), width: Math.max(1, data.width), height: Math.max(1, data.height),
        });
        toast.success(response.message);
        emit('cropped', response.data);
        open.value = false;
    } catch (error) {
        toast.error(error instanceof HttpError ? error.first() : 'The image could not be cropped.');
    } finally {
        saving.value = false;
    }
}
</script>

<template>
    <Modal v-model:open="open" title="Crop image" :description="asset ? `${asset.name} · ${asset.width} × ${asset.height} px` : undefined" size="lg">
        <div v-if="asset" class="space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="inline-flex rounded-md bg-sunken p-0.5 text-[12.5px] font-medium" role="group" aria-label="Aspect ratio">
                    <button v-for="option in RATIOS" :key="option.value" type="button" class="rounded-[5px] px-2.5 py-1 transition"
                            :class="ratio === option.value ? 'bg-surface text-ink shadow-card' : 'text-muted hover:text-ink'" :aria-pressed="ratio === option.value" @click="ratio = option.value">
                        {{ option.label }}
                    </button>
                </div>
                <p class="text-xs tabular-nums text-muted" aria-live="polite">Selection: <span class="font-medium text-ink">{{ selection.width }} × {{ selection.height }} px</span></p>
            </div>

            <div class="crop-stage overflow-hidden rounded-lg bg-[#1b1e24]">
                <img ref="image" :src="asset.preview" :alt="asset.alt_text ?? asset.name" class="block max-h-[56vh] max-w-full" />
            </div>

            <p class="flex items-start gap-2 rounded-md border border-warning/30 bg-warning-soft px-3 py-2 text-xs leading-relaxed text-body">
                <TriangleAlert class="mt-px size-4 shrink-0 text-warning" aria-hidden="true" />
                <span>Cropping overwrites the stored file and rebuilds its responsive variants. Every place that uses this image shows the cropped version, and the original cannot be restored.<template v-if="asset.usage_count"> It is currently used in {{ asset.usage_count }} {{ asset.usage_count === 1 ? 'place' : 'places' }}.</template></span>
            </p>
        </div>

        <template #footer>
            <Button variant="secondary" :disabled="saving" @click="open = false">Cancel</Button>
            <Button variant="primary" :loading="saving" :disabled="!ready" @click="apply">Crop image</Button>
        </template>
    </Modal>
</template>

<style scoped>
.crop-stage {
    height: min(56vh, 520px);
}

.crop-stage :deep(.cropper-container) {
    margin-inline: auto;
}
</style>
