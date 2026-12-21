<script setup lang="ts">
/**
 * Ordered set of images picked from the shared media library, each with its own caption and alt text.
 * Used for the package gallery and (compact) for the images of one itinerary day.
 */
import { ArrowDown, ArrowUp, GripVertical, ImagePlus, Trash2 } from '@lucide/vue';
import { ref } from 'vue';
import MediaPicker from '@/Components/media/MediaPicker.vue';
import Button from '@/Components/ui/Button.vue';
import SortableList from '@/Components/ui/SortableList.vue';
import { useToast } from '@/composables/useToast';
import type { MediaSummary } from '@/types';

export interface GalleryImage {
    media_asset_id: number;
    caption: string | null;
    alt_text: string | null;
    asset: MediaSummary;
}

const model = defineModel<GalleryImage[]>({ required: true });

const props = withDefaults(
    defineProps<{
        max?: number;
        compact?: boolean;
        addLabel?: string;
        /** Accessible context, e.g. "Day 2 image". */
        noun?: string;
        errors?: Record<string, string | undefined>;
        errorKey?: string;
        disabled?: boolean;
    }>(),
    { max: 60, noun: 'image' },
);

const toast = useToast();
const picking = ref(false);

function addMany(assets: MediaSummary[]): void {
    const existing = new Set(model.value.map((image) => image.media_asset_id));
    const fresh = assets.filter((asset) => !existing.has(asset.id));
    const room = props.max - model.value.length;

    if (fresh.length < assets.length) toast.info('Images that were already added were skipped.');
    if (fresh.length > room) toast.error(`Only ${props.max} images are allowed here.`);

    model.value = [
        ...model.value,
        ...fresh.slice(0, Math.max(0, room)).map((asset) => ({ media_asset_id: asset.id, caption: null, alt_text: asset.alt ?? null, asset })),
    ];
}

function remove(index: number): void {
    model.value = model.value.filter((_, i) => i !== index);
}

const error = (index: number, field: string): string | undefined => props.errors?.[`${props.errorKey}.${index}.${field}`];
</script>

<template>
    <div>
        <SortableList v-if="model.length" v-model="model" :item-key="(image) => image.media_asset_id" :class="compact ? 'grid gap-2 sm:grid-cols-2' : 'grid gap-3 lg:grid-cols-2'">
            <template #default="{ item, index, isFirst, isLast, moveUp, moveDown }">
                <div class="flex h-full gap-3 rounded-lg border border-line bg-surface p-2.5" :class="error(index, 'media_asset_id') && 'border-danger'">
                    <div class="flex shrink-0 flex-col items-center gap-1">
                        <button type="button" data-drag-handle class="inline-grid size-6 cursor-grab place-items-center rounded text-faint transition hover:bg-ink/5 hover:text-ink active:cursor-grabbing" :aria-label="`Drag to reorder ${noun} ${index + 1}`" :disabled="disabled">
                            <GripVertical class="size-4" />
                        </button>
                        <span class="text-[11px] font-medium tabular-nums text-faint">{{ index + 1 }}</span>
                    </div>
                    <img :src="item.asset.thumb ?? item.asset.url" :alt="item.alt_text ?? item.asset.alt ?? ''" loading="lazy"
                         class="shrink-0 rounded-md bg-sunken object-cover ring-1 ring-line" :class="compact ? 'size-16' : 'h-[88px] w-28'" />
                    <div class="min-w-0 flex-1 space-y-1.5">
                        <input v-model="item.caption" type="text" class="control py-1.5 text-[13px]" placeholder="Caption (optional)" maxlength="500" :disabled="disabled"
                               :aria-label="`Caption for ${noun} ${index + 1}`" :aria-invalid="error(index, 'caption') ? 'true' : undefined" />
                        <input v-model="item.alt_text" type="text" class="control py-1.5 text-[13px]" placeholder="Alt text — describe the image" maxlength="500" :disabled="disabled"
                               :aria-label="`Alt text for ${noun} ${index + 1}`" :aria-invalid="error(index, 'alt_text') ? 'true' : undefined" />
                        <p v-if="error(index, 'media_asset_id') || error(index, 'caption') || error(index, 'alt_text')" class="text-xs font-medium text-danger" role="alert">
                            {{ error(index, 'media_asset_id') || error(index, 'caption') || error(index, 'alt_text') }}
                        </p>
                    </div>
                    <div class="flex shrink-0 flex-col items-center">
                        <button type="button" class="inline-grid size-6 place-items-center rounded text-muted transition hover:bg-ink/5 hover:text-ink disabled:opacity-30" :disabled="isFirst || disabled" :aria-label="`Move ${noun} ${index + 1} earlier`" @click="moveUp">
                            <ArrowUp class="size-3.5" />
                        </button>
                        <button type="button" class="inline-grid size-6 place-items-center rounded text-muted transition hover:bg-ink/5 hover:text-ink disabled:opacity-30" :disabled="isLast || disabled" :aria-label="`Move ${noun} ${index + 1} later`" @click="moveDown">
                            <ArrowDown class="size-3.5" />
                        </button>
                        <button type="button" class="mt-auto inline-grid size-6 place-items-center rounded text-muted transition hover:bg-danger-soft hover:text-danger" :disabled="disabled" :aria-label="`Remove ${noun} ${index + 1}`" @click="remove(index)">
                            <Trash2 class="size-3.5" />
                        </button>
                    </div>
                </div>
            </template>
        </SortableList>

        <div v-else-if="!compact" class="grid place-items-center rounded-lg border border-dashed border-line-strong bg-canvas px-4 py-10 text-center">
            <div>
                <ImagePlus class="mx-auto size-6 text-muted" aria-hidden="true" />
                <p class="mt-2 text-sm font-medium text-ink">No gallery images yet</p>
                <p class="mt-0.5 text-[13px] text-muted">Pick several images at once from the shared media library, then drag them into order.</p>
            </div>
        </div>

        <div v-if="!disabled" class="flex flex-wrap items-center gap-3" :class="model.length || !compact ? 'mt-3' : ''">
            <Button size="sm" variant="secondary" :disabled="model.length >= max" @click="picking = true"><ImagePlus class="size-3.5" /> {{ addLabel ?? 'Add images' }}</Button>
            <span v-if="model.length" class="text-xs text-muted">{{ model.length }} / {{ max }}</span>
        </div>

        <MediaPicker v-model:open="picking" :agency-id="null" multiple @select-many="addMany" />
    </div>
</template>
