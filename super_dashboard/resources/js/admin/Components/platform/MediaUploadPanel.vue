<script setup lang="ts">
/**
 * Multi-file uploader for the Media Library: drop zone, upload target (shared library or one agency),
 * folder, and a per-file queue with progress and error messages. Files are sent one request each to
 * the existing upload endpoint (admin.media.upload).
 */
import { CircleAlert, CircleCheck, CloudUpload, LoaderCircle, X } from '@lucide/vue';
import { computed, ref, watch } from 'vue';
import Button from '@/Components/ui/Button.vue';
import Field from '@/Components/ui/Field.vue';
import Input from '@/Components/ui/Input.vue';
import Select from '@/Components/ui/Select.vue';
import { route } from '@/lib/route';
import { formatBytes, uniqueId } from '@/lib/utils';
import type { Option } from '@/types';

const props = defineProps<{
    agencies: Option<number>[];
    folders: string[];
    canUploadShared: boolean;
    /** Pre-select the target that matches the current library filter ("shared", an agency id, or null). */
    scope: string | null;
    folder: string | null;
    limits: { image_mb: number; video_mb: number; accept: string[] };
}>();

const emit = defineEmits<{ uploaded: [count: number]; close: [] }>();

interface QueueItem {
    key: string;
    file: File;
    status: 'queued' | 'uploading' | 'done' | 'error';
    progress: number;
    message: string | null;
}

const targets = computed<Option<string>[]>(() => [
    ...(props.canUploadShared ? [{ value: 'shared', label: 'Shared library (all websites)' }] : []),
    ...props.agencies.map((agency) => ({ value: String(agency.value), label: agency.label })),
]);

const initialTarget = (): string | null => {
    if (props.scope && targets.value.some((target) => target.value === props.scope)) return props.scope;
    return targets.value[0]?.value ?? null;
};

const target = ref<string | null>(initialTarget());
const folder = ref(props.folder ?? 'general');
const queue = ref<QueueItem[]>([]);
const dragging = ref(false);
const fileInput = ref<HTMLInputElement>();
const folderListId = uniqueId('folders');

watch(() => props.scope, () => (target.value = initialTarget()));
watch(() => props.folder, (value) => value && (folder.value = value));

const active = computed(() => queue.value.filter((item) => item.status === 'queued' || item.status === 'uploading').length);
const finished = computed(() => queue.value.filter((item) => item.status === 'done').length);
const failed = computed(() => queue.value.filter((item) => item.status === 'error').length);
const folderValid = computed(() => /^[a-z0-9][a-z0-9/_-]*$/i.test(folder.value.trim()) && folder.value.trim().length <= 120);

const CONCURRENCY = 3;
let running = 0;
let completedInBatch = 0;

function add(files: FileList | File[] | null | undefined): void {
    if (!files || !target.value || !folderValid.value) return;

    for (const file of Array.from(files)) {
        const item: QueueItem = { key: uniqueId('upload'), file, status: 'queued', progress: 0, message: null };
        const limit = (file.type.startsWith('video/') ? props.limits.video_mb : props.limits.image_mb) * 1048576;

        // Obvious problems are reported without a round-trip; the server validates the real content again.
        if (file.type && !props.limits.accept.includes(file.type)) {
            item.status = 'error';
            item.message = 'This file type is not allowed. Upload JPG, PNG, WebP, AVIF, SVG, MP4 or WebM.';
        } else if (file.size > limit) {
            item.status = 'error';
            item.message = `Too large (${formatBytes(file.size)}). The limit is ${limit / 1048576} MB.`;
        }

        queue.value.push(item);
    }

    if (fileInput.value) fileInput.value.value = '';
    pump();
}

function pump(): void {
    while (running < CONCURRENCY) {
        const next = queue.value.find((item) => item.status === 'queued');
        if (!next) break;
        send(next);
    }

    if (running === 0 && completedInBatch > 0) {
        emit('uploaded', completedInBatch);
        completedInBatch = 0;
    }
}

function send(item: QueueItem): void {
    running++;
    item.status = 'uploading';

    const body = new FormData();
    body.append('file', item.file);
    body.append('context', 'library');
    body.append('folder', folder.value.trim().toLowerCase());
    if (target.value && target.value !== 'shared') body.append('agency_id', target.value);

    const xhr = new XMLHttpRequest();
    xhr.open('POST', route('admin.media.upload'));
    xhr.setRequestHeader('Accept', 'application/json');
    xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    xhr.setRequestHeader('X-CSRF-TOKEN', document.querySelector<HTMLMetaElement>('meta[name="csrf-token"]')?.content ?? '');

    xhr.upload.onprogress = (event) => {
        if (event.lengthComputable) item.progress = Math.min(99, Math.round((event.loaded / event.total) * 100));
    };

    const finish = (ok: boolean, message: string | null): void => {
        item.status = ok ? 'done' : 'error';
        item.progress = ok ? 100 : item.progress;
        item.message = message;
        if (ok) completedInBatch++;
        running--;
        pump();
    };

    xhr.onload = () => {
        if (xhr.status >= 200 && xhr.status < 300) return finish(true, null);

        let message = `Upload failed (${xhr.status}).`;
        try {
            const data = JSON.parse(xhr.responseText) as { message?: string; errors?: Record<string, string[]> };
            message = Object.values(data.errors ?? {})[0]?.[0] ?? data.message ?? message;
        } catch {
            if (xhr.status === 413) message = 'The server rejected this file as too large.';
            if (xhr.status === 429) message = 'Too many uploads at once. Wait a minute and try again.';
            if (xhr.status === 419) message = 'Your session expired. Reload the page and try again.';
        }
        finish(false, message);
    };
    xhr.onerror = () => finish(false, 'Network error. Check your connection and try again.');

    xhr.send(body);
}

function retry(item: QueueItem): void {
    item.status = 'queued';
    item.progress = 0;
    item.message = null;
    pump();
}

function clearFinished(): void {
    queue.value = queue.value.filter((item) => item.status === 'queued' || item.status === 'uploading');
}

defineExpose({ add, browse: () => fileInput.value?.click() });
</script>

<template>
    <section class="card overflow-hidden" aria-label="Upload files">
        <header class="flex flex-wrap items-center justify-between gap-3 border-b border-line px-5 py-3.5">
            <div>
                <h2 class="text-[15px] font-semibold text-ink">Upload files</h2>
                <p class="mt-0.5 text-[13px] text-muted">Images up to {{ limits.image_mb }} MB (JPG, PNG, WebP, AVIF, SVG) · videos up to {{ limits.video_mb }} MB (MP4, WebM).</p>
            </div>
            <Button variant="ghost" size="sm" icon aria-label="Close upload panel" :disabled="active > 0" @click="emit('close')"><X class="size-4" /></Button>
        </header>

        <div v-if="!targets.length" class="px-5 py-6 text-[13px] text-muted">
            You are not assigned to an agency yet, and the shared library can only be extended by catalogue managers. Ask a Super Admin for access.
        </div>

        <div v-else class="grid gap-5 p-5 lg:grid-cols-[minmax(0,280px)_minmax(0,1fr)]">
            <div class="space-y-4">
                <Field label="Upload to" v-slot="f" :hint="canUploadShared ? 'Shared files can be used by every website.' : 'The shared library is read-only for you.'">
                    <Select v-model="target" :options="targets" v-bind="f" :disabled="active > 0" />
                </Field>
                <Field label="Folder" v-slot="f" :error="folderValid ? null : 'Use letters, digits, hyphens, underscores and “/” for sub-folders.'" hint="Pick an existing folder or type a new one.">
                    <Input v-model="folder" v-bind="f" :list="folderListId" :disabled="active > 0" spellcheck="false" autocomplete="off" />
                </Field>
                <datalist :id="folderListId"><option v-for="name in folders" :key="name" :value="name" /></datalist>
            </div>

            <div>
                <button type="button"
                        class="flex w-full flex-col items-center justify-center gap-2 rounded-lg border-2 border-dashed px-6 py-8 text-center transition"
                        :class="dragging ? 'border-brand-400 bg-brand-50 text-brand-700' : 'border-line-strong bg-canvas/60 text-muted hover:border-faint hover:bg-canvas hover:text-ink'"
                        :disabled="!folderValid"
                        @click="fileInput?.click()"
                        @dragover.prevent="dragging = true" @dragleave.prevent="dragging = false" @drop.prevent.stop="dragging = false; add($event.dataTransfer?.files)">
                    <CloudUpload class="size-6" aria-hidden="true" />
                    <span class="text-sm font-medium text-ink">Drop files here or click to browse</span>
                    <span class="text-xs">Several files can be uploaded at once.</span>
                </button>
                <input ref="fileInput" type="file" class="sr-only" multiple tabindex="-1" :accept="limits.accept.join(',')" aria-label="Choose files to upload" @change="add(($event.target as HTMLInputElement).files)" />

                <div v-if="queue.length" class="mt-4">
                    <div class="mb-2 flex items-center justify-between gap-3 text-xs text-muted" aria-live="polite">
                        <span>
                            <template v-if="active">Uploading {{ active }} {{ active === 1 ? 'file' : 'files' }}…</template>
                            <template v-else>{{ finished }} uploaded<template v-if="failed"> · <span class="font-medium text-danger">{{ failed }} failed</span></template></template>
                        </span>
                        <button v-if="!active" type="button" class="font-medium text-body underline-offset-2 hover:text-ink hover:underline" @click="clearFinished">Clear list</button>
                    </div>
                    <ul class="scroll-slim max-h-64 divide-y divide-line overflow-y-auto rounded-md border border-line">
                        <li v-for="item in queue" :key="item.key" class="px-3 py-2.5">
                            <div class="flex items-center gap-3">
                                <LoaderCircle v-if="item.status === 'uploading'" class="size-4 shrink-0 animate-spin text-brand-500" aria-hidden="true" />
                                <CircleCheck v-else-if="item.status === 'done'" class="size-4 shrink-0 text-success" aria-hidden="true" />
                                <CircleAlert v-else-if="item.status === 'error'" class="size-4 shrink-0 text-danger" aria-hidden="true" />
                                <span v-else class="size-4 shrink-0 rounded-full border-2 border-line-strong" aria-hidden="true" />
                                <span class="min-w-0 flex-1 truncate text-[13px] font-medium text-ink">{{ item.file.name }}</span>
                                <span class="shrink-0 text-xs tabular-nums text-muted">
                                    <template v-if="item.status === 'uploading'">{{ item.progress }}%</template>
                                    <template v-else-if="item.status === 'queued'">Waiting</template>
                                    <template v-else>{{ formatBytes(item.file.size) }}</template>
                                </span>
                                <Button v-if="item.status === 'error' && item.message && !item.message.startsWith('This file type') && !item.message.startsWith('Too large')" size="xs" variant="secondary" @click="retry(item)">Retry</Button>
                            </div>
                            <div v-if="item.status === 'uploading' || item.status === 'queued'" class="mt-2 h-1 overflow-hidden rounded-full bg-sunken" role="progressbar" :aria-valuenow="item.progress" aria-valuemin="0" aria-valuemax="100" :aria-label="`Upload progress for ${item.file.name}`">
                                <div class="h-full rounded-full bg-brand-500 transition-[width] duration-200" :style="{ width: `${item.progress}%` }" />
                            </div>
                            <p v-if="item.status === 'error'" class="mt-1 pl-7 text-xs font-medium text-danger" role="alert">{{ item.message }}</p>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
</template>
