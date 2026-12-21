<script setup lang="ts">
/**
 * Detail drawer of one media asset: preview, facts, editable metadata, responsive variants, usage,
 * and the file actions (copy URL, crop, replace, delete). Loads the full record on open.
 */
import { router } from '@inertiajs/vue3';
import { ArrowUpRight, Check, Crop, Film, Link2, LoaderCircle, Lock, Replace, Trash2 } from '@lucide/vue';
import { computed, reactive, ref, watch } from 'vue';
import Badge from '@/Components/ui/Badge.vue';
import Button from '@/Components/ui/Button.vue';
import CopyButton from '@/Components/ui/CopyButton.vue';
import Drawer from '@/Components/ui/Drawer.vue';
import Field from '@/Components/ui/Field.vue';
import Input from '@/Components/ui/Input.vue';
import TagInput from '@/Components/ui/TagInput.vue';
import Textarea from '@/Components/ui/Textarea.vue';
import { useConfirm } from '@/composables/useConfirm';
import { useToast } from '@/composables/useToast';
import { http, HttpError } from '@/lib/http';
import { route } from '@/lib/route';
import { copyToClipboard, formatBytes, formatDateTime, uniqueId } from '@/lib/utils';
import MediaCropModal from './MediaCropModal.vue';
import type { MediaDetail } from './types';

const open = defineModel<boolean>('open', { default: false });

const props = defineProps<{ assetId: number | null; folders: string[]; accept: string[] }>();

/** changed: metadata / file changed (refresh the grid). deleted: the asset is gone. */
const emit = defineEmits<{ changed: []; deleted: [] }>();

const toast = useToast();
const confirm = useConfirm();

const asset = ref<MediaDetail | null>(null);
const loading = ref(false);
const loadError = ref<string | null>(null);
const saving = ref(false);
const replacing = ref(false);
const cropOpen = ref(false);
const errors = ref<Record<string, string[]>>({});
const replaceInput = ref<HTMLInputElement>();
const folderListId = uniqueId('drawer-folders');

const form = reactive({ title: '', alt_text: '', caption: '', credit: '', folder: 'general', tags: [] as string[] });

function fill(detail: MediaDetail): void {
    asset.value = detail;
    form.title = detail.title ?? '';
    form.alt_text = detail.alt_text ?? '';
    form.caption = detail.caption ?? '';
    form.credit = detail.credit ?? '';
    form.folder = detail.folder;
    form.tags = [...detail.tags];
    errors.value = {};
}

async function load(id: number): Promise<void> {
    loading.value = true;
    loadError.value = null;
    asset.value = null;

    try {
        fill((await http.get<{ data: MediaDetail }>(route('admin.media.show', id))).data);
    } catch (error) {
        loadError.value = error instanceof HttpError && error.status === 404 ? 'This file no longer exists.' : 'The file details could not be loaded.';
    } finally {
        loading.value = false;
    }
}

watch(() => [open.value, props.assetId] as const, ([isOpen, id]) => {
    if (isOpen && id !== null) load(id);
});

const dirty = computed(() => {
    const a = asset.value;
    if (!a) return false;
    return form.title !== (a.title ?? '') || form.alt_text !== (a.alt_text ?? '') || form.caption !== (a.caption ?? '')
        || form.credit !== (a.credit ?? '') || form.folder !== a.folder || JSON.stringify(form.tags) !== JSON.stringify(a.tags);
});

const facts = computed(() => {
    const a = asset.value;
    if (!a) return [];
    return [
        { label: 'Dimensions', value: a.width && a.height ? `${a.width} × ${a.height} px` : a.is_vector ? 'Vector (scales freely)' : '—' },
        { label: 'File size', value: formatBytes(a.size) },
        { label: 'Type', value: a.mime_type },
        { label: 'Library', value: a.is_shared ? 'Shared (all websites)' : (a.agency?.name ?? '—') },
        { label: 'Original name', value: a.original_name ?? '—' },
        { label: 'Uploaded', value: `${formatDateTime(a.created_at)}${a.uploaded_by ? ` by ${a.uploaded_by}` : ''}` },
    ];
});

const error = (key: string): string | null => errors.value[key]?.[0] ?? null;

const copied = ref(false);

async function copyUrl(): Promise<void> {
    if (!asset.value) return;
    // The public URL is absolute on a CDN / S3 disk and root-relative on the local disk.
    const url = new URL(asset.value.url, window.location.origin).href;

    if (await copyToClipboard(url)) {
        copied.value = true;
        window.setTimeout(() => (copied.value = false), 1800);
    } else {
        toast.error('Copying is not available in this browser. Use "Open original" and copy the address.');
    }
}

async function save(): Promise<void> {
    if (!asset.value) return;
    saving.value = true;
    errors.value = {};

    try {
        const response = await http.put<{ data: MediaDetail; message: string }>(route('admin.media.update', asset.value.id), { ...form });
        fill(response.data);
        toast.success(response.message);
        emit('changed');
    } catch (e) {
        if (e instanceof HttpError && e.status === 422) errors.value = e.errors;
        else toast.error(e instanceof HttpError ? e.first() : 'The changes could not be saved.');
    } finally {
        saving.value = false;
    }
}

async function replace(files: FileList | null): Promise<void> {
    const file = files?.[0];
    if (replaceInput.value) replaceInput.value.value = '';
    if (!file || !asset.value) return;

    const ok = await confirm({
        title: 'Replace this file?',
        message: `"${asset.value.name}" keeps its place in the library and every reference to it${asset.value.usage_count ? ` (${asset.value.usage_count} in use)` : ''} will show "${file.name}" instead. The current file is deleted.`,
        confirmLabel: 'Replace file',
    });
    if (!ok) return;

    replacing.value = true;
    const body = new FormData();
    body.append('file', file);

    try {
        const response = await http.post<{ data: MediaDetail; message: string }>(route('admin.media.replace', asset.value.id), body);
        fill(response.data);
        toast.success(response.message);
        emit('changed');
    } catch (e) {
        toast.error(e instanceof HttpError ? e.first() : 'The file could not be replaced.');
    } finally {
        replacing.value = false;
    }
}

function onCropped(detail: MediaDetail): void {
    fill(detail);
    emit('changed');
}

async function destroy(): Promise<void> {
    const a = asset.value;
    if (!a || a.usage_count > 0) return;

    const ok = await confirm({
        title: `Delete "${a.name}"?`,
        message: 'The file and its generated variants are removed permanently. This cannot be undone.',
        confirmLabel: 'Delete file',
        tone: 'danger',
    });
    if (!ok) return;

    router.delete(route('admin.media.destroy', a.id), {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => {
            open.value = false;
            emit('deleted');
        },
    });
}
</script>

<template>
    <Drawer v-model:open="open" :title="asset?.name ?? 'File details'" :description="asset ? `${asset.folder} · ${asset.is_shared ? 'Shared library' : asset.agency?.name}` : undefined" width="lg">
        <div v-if="loading" class="grid place-items-center py-24 text-muted"><LoaderCircle class="size-5 animate-spin" aria-label="Loading" /></div>
        <p v-else-if="loadError" class="rounded-md border border-danger/20 bg-danger-soft px-4 py-3 text-[13px] font-medium text-danger" role="alert">{{ loadError }}</p>

        <div v-else-if="asset" class="space-y-6">
            <!-- Preview -->
            <div class="checker grid max-h-[340px] min-h-40 place-items-center overflow-hidden rounded-lg ring-1 ring-line">
                <img v-if="asset.kind === 'image'" :src="asset.preview" :alt="asset.alt_text ?? asset.name" class="max-h-[340px] max-w-full object-contain" :class="asset.is_vector && 'h-40 p-6'" />
                <video v-else-if="asset.kind === 'video'" :src="asset.url" controls preload="metadata" class="max-h-[340px] w-full bg-ink" />
                <Film v-else class="size-8 text-muted" aria-hidden="true" />
            </div>

            <!-- File actions -->
            <div class="flex flex-wrap items-center gap-2">
                <Button size="sm" variant="secondary" @click="copyUrl"><component :is="copied ? Check : Link2" class="size-3.5" :class="copied && 'text-success'" /> {{ copied ? 'Copied' : 'Copy URL' }}</Button>
                <Button size="sm" variant="secondary" :href="asset.url" external target="_blank" rel="noopener">Open original <ArrowUpRight class="size-3.5" /></Button>
                <template v-if="asset.can_edit">
                    <Button v-if="asset.is_croppable" size="sm" variant="secondary" @click="cropOpen = true"><Crop class="size-3.5" /> Crop</Button>
                    <Button size="sm" variant="secondary" :loading="replacing" @click="replaceInput?.click()"><Replace v-if="!replacing" class="size-3.5" /> Replace {{ asset.kind === 'video' ? 'video' : 'image' }}</Button>
                    <input ref="replaceInput" type="file" class="sr-only" tabindex="-1" :accept="accept.filter((mime) => mime.startsWith(asset!.kind + '/')).join(',')" aria-label="Choose the replacement file" @change="replace(($event.target as HTMLInputElement).files)" />
                </template>
            </div>

            <p v-if="!asset.can_edit" class="flex items-start gap-2 rounded-md border border-line bg-canvas px-3 py-2.5 text-xs leading-relaxed text-body">
                <Lock class="mt-px size-3.5 shrink-0 text-muted" aria-hidden="true" />
                This file belongs to the shared library. You can use it on your websites, but only catalogue managers can change or delete it.
            </p>

            <!-- Facts -->
            <dl class="grid grid-cols-1 gap-x-6 gap-y-3 text-[13px] sm:grid-cols-2">
                <div v-for="fact in facts" :key="fact.label" class="min-w-0">
                    <dt class="text-[11px] uppercase tracking-wide text-faint">{{ fact.label }}</dt>
                    <dd class="mt-0.5 break-words text-ink">{{ fact.value }}</dd>
                </div>
            </dl>

            <!-- Metadata -->
            <form class="space-y-4 border-t border-line pt-5" @submit.prevent="save">
                <Field label="Alt text" :error="error('alt_text')" v-slot="f" hint="Describes the image for screen readers and search engines. Leave empty only for purely decorative images.">
                    <Textarea v-model="form.alt_text" v-bind="f" :rows="2" :disabled="!asset.can_edit" maxlength="500" placeholder="e.g. Overwater villas at sunset in the Maldives" />
                </Field>
                <div class="grid gap-4 sm:grid-cols-2">
                    <Field label="Title" :error="error('title')" v-slot="f">
                        <Input v-model="form.title" v-bind="f" :disabled="!asset.can_edit" maxlength="200" />
                    </Field>
                    <Field label="Folder" :error="error('folder')" v-slot="f" hint="Change it to move the file.">
                        <Input v-model="form.folder" v-bind="f" :list="folderListId" :disabled="!asset.can_edit" spellcheck="false" autocomplete="off" />
                    </Field>
                </div>
                <datalist :id="folderListId"><option v-for="name in folders" :key="name" :value="name" /></datalist>
                <Field label="Caption" :error="error('caption')" v-slot="f" optional>
                    <Input v-model="form.caption" v-bind="f" :disabled="!asset.can_edit" maxlength="500" />
                </Field>
                <Field label="Credit" :error="error('credit')" v-slot="f" optional hint="Photographer or licence attribution.">
                    <Input v-model="form.credit" v-bind="f" :disabled="!asset.can_edit" maxlength="500" />
                </Field>
                <Field label="Tags" :error="error('tags') ?? error('tags.0')" v-slot="f" optional hint="Used by search. Press Enter after each tag.">
                    <TagInput v-if="asset.can_edit" v-model="form.tags" :id="f.id" :max="20" placeholder="beach, sunset, family…" />
                    <p v-else class="text-[13px] text-body">{{ form.tags.join(', ') || '—' }}</p>
                </Field>
                <div v-if="asset.can_edit" class="flex justify-end">
                    <Button type="submit" variant="primary" :loading="saving" :disabled="!dirty">Save details</Button>
                </div>
            </form>

            <!-- Variants -->
            <section v-if="asset.kind === 'image'" class="border-t border-line pt-5">
                <h3 class="text-[13px] font-semibold text-ink">Responsive variants</h3>
                <p class="mt-0.5 text-xs text-muted">Optimised WebP copies served to visitors depending on their screen size.</p>
                <ul v-if="asset.variants.length" class="mt-3 divide-y divide-line rounded-md border border-line text-[13px]">
                    <li v-for="variant in asset.variants" :key="variant.width" class="flex items-center gap-3 px-3 py-2">
                        <span class="w-16 shrink-0 font-mono text-[12px] font-medium text-ink">{{ variant.width }}w</span>
                        <a :href="variant.url" target="_blank" rel="noopener" class="min-w-0 flex-1 truncate font-mono text-[11.5px] text-muted hover:text-ink hover:underline">{{ variant.url.split('/').pop() }}</a>
                        <CopyButton :text="variant.url" :label="`Copy URL of the ${variant.width}px variant`">Copy</CopyButton>
                    </li>
                </ul>
                <p v-else-if="asset.is_vector" class="mt-3 text-[13px] text-muted">SVG files are resolution-independent and are served as they are.</p>
                <p v-else-if="asset.variants_pending" class="mt-3 rounded-md border border-info/20 bg-info-soft px-3 py-2 text-xs text-body">
                    Variants are generated in the background by the queue worker. Until then the original file is served.
                </p>
            </section>

            <!-- Usage -->
            <section class="border-t border-line pt-5">
                <div class="flex items-center justify-between gap-3">
                    <h3 class="text-[13px] font-semibold text-ink">Where it is used</h3>
                    <Badge :tone="asset.usage_count ? 'success' : 'neutral'">{{ asset.usage_count ? `In use · ${asset.usage_count}` : 'Not in use' }}</Badge>
                </div>
                <ul v-if="asset.usage.length" class="mt-3 divide-y divide-line rounded-md border border-line text-[13px]">
                    <li v-for="(row, index) in asset.usage" :key="index" class="flex items-baseline gap-3 px-3 py-2">
                        <span class="w-40 shrink-0 text-xs text-muted">{{ row.label }}</span>
                        <span class="min-w-0 flex-1 text-ink">{{ row.where }}<span v-if="row.agency && row.agency !== row.where" class="text-muted"> · {{ row.agency }}</span></span>
                    </li>
                </ul>
                <p v-else class="mt-2 text-[13px] text-muted">No destination, package, brand or page section references this file.</p>
            </section>

            <!-- Delete -->
            <section v-if="asset.can_edit" class="border-t border-line pt-5">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <p class="max-w-sm text-xs leading-relaxed text-muted">
                        <template v-if="asset.usage_count">This file cannot be deleted while it is in use. Remove or replace it in the places listed above first.</template>
                        <template v-else>Deleting removes the file and its variants permanently.</template>
                    </p>
                    <Button variant="danger" size="sm" :disabled="asset.usage_count > 0" :title="asset.usage_count ? 'In use — cannot be deleted' : undefined" @click="destroy"><Trash2 class="size-3.5" /> Delete file</Button>
                </div>
            </section>
        </div>

        <MediaCropModal v-model:open="cropOpen" :asset="asset" @cropped="onCropped" />
    </Drawer>
</template>

<style scoped>
/* Mid-tone transparency grid: both dark and white (light-variant) logos stay visible on it. */
.checker {
    background-color: #cfd2d7;
    background-image:
        linear-gradient(45deg, #c1c5cb 25%, transparent 25%, transparent 75%, #c1c5cb 75%),
        linear-gradient(45deg, #c1c5cb 25%, transparent 25%, transparent 75%, #c1c5cb 75%);
    background-size: 16px 16px;
    background-position: 0 0, 8px 8px;
}
</style>
