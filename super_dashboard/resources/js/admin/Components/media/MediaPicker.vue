<script setup lang="ts">
/**
 * Media library picker: browse, search and upload (drag & drop, multiple files) without leaving the form.
 *
 *   <MediaPicker v-model:open="open" :agency-id="agency.id" @select="(asset) => …" />
 *   <MediaPicker v-model:open="open" multiple @select-many="(assets) => …" />
 *
 * agencyId = null browses the shared library only; with an agency it shows shared + that agency's files.
 */
import { CloudUpload, ImageOff, LoaderCircle } from '@lucide/vue';
import { ref, watch } from 'vue';
import Button from '@/Components/ui/Button.vue';
import Modal from '@/Components/ui/Modal.vue';
import SearchInput from '@/Components/ui/SearchInput.vue';
import Select from '@/Components/ui/Select.vue';
import { useToast } from '@/composables/useToast';
import { http, HttpError } from '@/lib/http';
import { route } from '@/lib/route';
import { debounce } from '@/lib/utils';
import type { MediaSummary } from '@/types';

const open = defineModel<boolean>('open', { default: false });

const props = withDefaults(
    defineProps<{
        agencyId?: number | null;
        multiple?: boolean;
        kind?: 'image' | 'video';
        /** "wizard" parks uploads in a holding folder until the website is generated. */
        uploadContext?: 'library' | 'wizard';
        uploadFolder?: string;
    }>(),
    { agencyId: null, kind: 'image', uploadContext: 'library' },
);

const emit = defineEmits<{ select: [asset: MediaSummary]; 'select-many': [assets: MediaSummary[]] }>();

interface BrowseResponse {
    data: MediaSummary[];
    next_page: number | null;
    total: number;
    folders: string[];
}

const toast = useToast();
const assets = ref<MediaSummary[]>([]);
const folders = ref<string[]>([]);
const search = ref('');
const folder = ref<string | null>(null);
const nextPage = ref<number | null>(null);
const total = ref(0);
const loading = ref(false);
const uploading = ref(0);
const dragging = ref(false);
const picked = ref<MediaSummary[]>([]);
const fileInput = ref<HTMLInputElement>();

async function load(page = 1): Promise<void> {
    loading.value = true;
    try {
        const params: Record<string, unknown> = { page, kind: props.kind };
        if (props.agencyId) params.agency_id = props.agencyId;
        if (search.value) params.search = search.value;
        if (folder.value) params.folder = folder.value;

        const response = await http.get<BrowseResponse>(route('admin.media.browse', params));
        assets.value = page === 1 ? response.data : [...assets.value, ...response.data];
        nextPage.value = response.next_page;
        total.value = response.total;
        folders.value = response.folders;
    } catch (error) {
        toast.error(error instanceof HttpError ? error.first() : 'The media library could not be loaded.');
    } finally {
        loading.value = false;
    }
}

const reload = debounce(() => load(1), 250);

watch(open, (isOpen) => {
    if (isOpen) {
        picked.value = [];
        load(1);
    }
});
watch([search, folder], reload);

async function upload(files: FileList | File[] | null): Promise<void> {
    if (!files) return;

    for (const file of Array.from(files)) {
        uploading.value++;
        const body = new FormData();
        body.append('file', file);
        body.append('context', props.uploadContext);
        if (props.agencyId) body.append('agency_id', String(props.agencyId));
        if (props.uploadFolder) body.append('folder', props.uploadFolder);

        try {
            const { data } = await http.post<{ data: MediaSummary }>(route('admin.media.upload'), body);
            assets.value = [data, ...assets.value];
            total.value++;
            if (props.multiple) picked.value.push(data);
            else choose(data);
        } catch (error) {
            toast.error(`${file.name}: ${error instanceof HttpError ? error.first() : 'upload failed.'}`);
        } finally {
            uploading.value--;
        }
    }

    if (fileInput.value) fileInput.value.value = '';
}

function choose(asset: MediaSummary): void {
    if (props.multiple) {
        const index = picked.value.findIndex((item) => item.id === asset.id);
        index === -1 ? picked.value.push(asset) : picked.value.splice(index, 1);
        return;
    }
    emit('select', asset);
    open.value = false;
}

function confirmMany(): void {
    emit('select-many', [...picked.value]);
    open.value = false;
}

const isPicked = (asset: MediaSummary): boolean => picked.value.some((item) => item.id === asset.id);
</script>

<template>
    <Modal v-model:open="open" title="Media library" :description="multiple ? 'Select one or more files, or upload new ones.' : 'Select a file or upload a new one.'" size="xl" flush>
        <div class="flex flex-wrap items-center gap-2 border-b border-line px-6 py-3">
            <SearchInput v-model="search" placeholder="Search by name, alt text or tag…" class="sm:w-80" />
            <Select v-model="folder" :options="folders" placeholder="All folders" class="w-48" size="sm" aria-label="Folder" />
            <span class="ml-auto text-xs text-muted">{{ total }} {{ total === 1 ? 'file' : 'files' }}</span>
            <Button variant="primary" size="sm" :loading="uploading > 0" @click="fileInput?.click()"><CloudUpload class="size-4" /> Upload</Button>
            <input ref="fileInput" type="file" class="sr-only" multiple :accept="kind === 'video' ? 'video/mp4,video/webm' : 'image/jpeg,image/png,image/webp,image/avif,image/svg+xml'" tabindex="-1" @change="upload(($event.target as HTMLInputElement).files)" />
        </div>

        <div class="relative min-h-[46vh] px-6 py-5" @dragover.prevent="dragging = true" @dragleave.prevent="dragging = false" @drop.prevent="dragging = false; upload($event.dataTransfer?.files ?? null)">
            <div v-if="dragging" class="pointer-events-none absolute inset-3 z-10 grid place-items-center rounded-xl border-2 border-dashed border-brand-400 bg-brand-50/90 text-brand-700">
                <p class="flex items-center gap-2 text-sm font-medium"><CloudUpload class="size-5" /> Drop files to upload</p>
            </div>

            <ul v-if="assets.length" class="grid grid-cols-2 gap-3 sm:grid-cols-4 lg:grid-cols-6">
                <li v-for="asset in assets" :key="asset.id">
                    <button type="button" class="group relative block aspect-square w-full overflow-hidden rounded-lg bg-sunken ring-1 ring-line transition hover:ring-2 hover:ring-ink"
                            :class="isPicked(asset) && 'ring-2 !ring-brand-500'" :aria-pressed="multiple ? isPicked(asset) : undefined" :title="asset.name" @click="choose(asset)">
                        <img v-if="asset.thumb || asset.kind === 'image'" :src="asset.thumb ?? asset.url" :alt="asset.alt ?? asset.name" loading="lazy" class="size-full object-cover" :class="asset.url.endsWith('.svg') && 'object-contain p-3'" />
                        <span v-else class="grid size-full place-items-center text-muted"><ImageOff class="size-6" /></span>
                        <span class="absolute inset-x-0 bottom-0 truncate bg-gradient-to-t from-ink/80 to-transparent px-2 pb-1.5 pt-5 text-left text-[11px] text-white opacity-0 transition group-hover:opacity-100 group-focus-visible:opacity-100">{{ asset.name }}</span>
                        <span v-if="isPicked(asset)" class="absolute right-1.5 top-1.5 inline-grid size-5 place-items-center rounded-full bg-brand-500 text-[11px] font-semibold text-white">{{ picked.findIndex((item) => item.id === asset.id) + 1 }}</span>
                    </button>
                </li>
            </ul>

            <div v-else-if="!loading" class="grid min-h-[40vh] place-items-center text-center">
                <div>
                    <span class="mx-auto mb-3 inline-grid size-12 place-items-center rounded-xl border border-line bg-canvas text-muted"><CloudUpload class="size-5" /></span>
                    <p class="text-sm font-medium text-ink">{{ search || folder ? 'No files match your search' : 'No files yet' }}</p>
                    <p class="mt-1 text-[13px] text-muted">Drag and drop files here, or use the upload button.</p>
                </div>
            </div>

            <div v-if="loading" class="grid place-items-center py-8 text-muted"><LoaderCircle class="size-5 animate-spin" /></div>
            <div v-else-if="nextPage" class="mt-5 text-center"><Button variant="secondary" size="sm" @click="load(nextPage!)">Load more</Button></div>
        </div>

        <template v-if="multiple" #footer>
            <span class="mr-auto text-[13px] text-muted">{{ picked.length }} selected</span>
            <Button variant="secondary" @click="open = false">Cancel</Button>
            <Button variant="primary" :disabled="!picked.length" @click="confirmMany">Add selected</Button>
        </template>
    </Modal>
</template>
