<script setup lang="ts">
/**
 * Single-image form field bound to a media id. Shows a preview and opens the media picker.
 *
 *   <ImageField v-model="form.cover_media_id" :preview="props.package.cover" :agency-id="null" label="Cover image" />
 *
 * `preview` is the summary of the currently saved asset (so the field can show it before anything is picked).
 */
import { ImagePlus, Replace, Trash2 } from '@lucide/vue';
import { ref, watch } from 'vue';
import Button from '@/Components/ui/Button.vue';
import { cn } from '@/lib/utils';
import type { MediaSummary } from '@/types';
import MediaPicker from './MediaPicker.vue';

const model = defineModel<number | null>();

const props = withDefaults(
    defineProps<{
        preview?: MediaSummary | null;
        agencyId?: number | null;
        aspect?: 'video' | 'square' | 'wide' | 'logo';
        uploadContext?: 'library' | 'wizard';
        uploadFolder?: string;
        emptyLabel?: string;
        class?: string;
    }>(),
    { aspect: 'video', uploadContext: 'library' },
);

const emit = defineEmits<{ change: [asset: MediaSummary | null] }>();

const open = ref(false);
const current = ref<MediaSummary | null>(props.preview ?? null);

watch(() => props.preview, (value) => (current.value = value ?? null));
watch(model, (id) => {
    if (id === null || id === undefined) current.value = null;
});

function select(asset: MediaSummary): void {
    current.value = asset;
    model.value = asset.id;
    emit('change', asset);
}

function clear(): void {
    current.value = null;
    model.value = null;
    emit('change', null);
}

const aspects = { video: 'aspect-video', square: 'aspect-square', wide: 'aspect-[21/9]', logo: 'aspect-[3/1]' };
</script>

<template>
    <div :class="cn('group relative overflow-hidden rounded-lg border border-dashed border-line-strong bg-canvas', aspects[aspect], $props.class)">
        <template v-if="current">
            <img :src="current.thumb ?? current.url" :alt="current.alt ?? ''" class="size-full" :class="aspect === 'logo' || current.url.endsWith('.svg') ? 'object-contain p-4' : 'object-cover'" />
            <div class="absolute inset-0 flex items-end justify-end gap-1.5 bg-gradient-to-t from-ink/55 via-transparent to-transparent p-2 opacity-0 transition group-focus-within:opacity-100 group-hover:opacity-100">
                <Button size="xs" variant="secondary" @click="open = true"><Replace class="size-3.5" /> Change</Button>
                <Button size="xs" variant="secondary" icon aria-label="Remove image" @click="clear"><Trash2 class="size-3.5" /></Button>
            </div>
        </template>
        <button v-else type="button" class="flex size-full flex-col items-center justify-center gap-1.5 text-muted transition hover:bg-sunken hover:text-ink" @click="open = true">
            <ImagePlus class="size-5" aria-hidden="true" />
            <span class="text-xs font-medium">{{ emptyLabel ?? 'Choose image' }}</span>
        </button>
        <MediaPicker v-model:open="open" :agency-id="agencyId" :upload-context="uploadContext" :upload-folder="uploadFolder" @select="select" />
    </div>
</template>
